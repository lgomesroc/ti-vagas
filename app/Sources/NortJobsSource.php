<?php

namespace App\Sources;

use App\Contracts\VacancySource;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class NortJobsSource implements VacancySource
{
    private array $stats = [];

    public function __construct(
        private readonly string $sourceName,
        private readonly string $catalogUrl,
        private readonly int $maxPages = 3,
        private readonly int $maxJobs = 120,
        private readonly int $requestDelayMs = 150,
        private readonly ?string $caBundle = null,
    ) {
    }

    public function name(): string
    {
        return $this->sourceName;
    }

    public function diagnostics(): array
    {
        return $this->stats;
    }

    public function fetch(): iterable
    {
        $this->stats = [
            'Páginas consultadas' => 0,
            'Cartões encontrados' => 0,
            'Detalhes consultados' => 0,
            'Vagas de TI júnior enviadas' => 0,
            'Descartadas por senioridade/área' => 0,
            'Descartadas fora do Brasil' => 0,
            'Falhas' => 0,
        ];

        // Reaproveita a primeira resposta: antes o catálogo era solicitado
        // duas vezes seguidas (uma na paginação e outra no processamento).
        $pages = [$this->catalogUrl];
        $visitedPages = [];
        $jobs = [];
        $seen = [];

        // Descobre a próxima página a partir de cada página visitada. O Vagas Dev
        // expõe uma sequência de paginação; não necessariamente todos os links
        // (1, 2, 3...) na primeira resposta.
        for ($pageIndex = 0; $pageIndex < count($pages) && $pageIndex < max(1, $this->maxPages); $pageIndex++) {
            $pageUrl = $pages[$pageIndex];
            if (isset($visitedPages[$pageUrl])) {
                continue;
            }
            $visitedPages[$pageUrl] = true;

            try {
                $html = $this->get($pageUrl);
            } catch (Throwable $exception) {
                $this->stats['Falhas']++;
                Log::warning('NortJobs: falha ao consultar catálogo.', [
                    'source' => $this->sourceName,
                    'url' => $pageUrl,
                    'error' => $exception->getMessage(),
                ]);
                continue;
            }

            $this->stats['Páginas consultadas']++;

            foreach ($this->catalogPages($html, $pageUrl) as $nextPage) {
                if (!isset($visitedPages[$nextPage]) && !in_array($nextPage, $pages, true)) {
                    $pages[] = $nextPage;
                }
            }

            foreach ($this->parseCards($html) as $card) {
                $this->stats['Cartões encontrados']++;

                if (isset($seen[$card['external_id']])) {
                    continue;
                }
                $seen[$card['external_id']] = true;

                if (count($jobs) >= $this->maxJobs) {
                    break 2;
                }

                try {
                    $detailHtml = $this->get($card['detail_url']);
                    $this->stats['Detalhes consultados']++;
                } catch (Throwable $exception) {
                    $this->stats['Falhas']++;
                    Log::warning('NortJobs: falha ao consultar detalhe da vaga.', [
                        'source' => $this->sourceName,
                        'external_id' => $card['external_id'],
                        'url' => $card['detail_url'],
                        'error' => $exception->getMessage(),
                    ]);
                    $this->delay();
                    continue;
                }

                $detail = $this->parseDetail($detailHtml, $card);
                if (!$this->isEligible($detail, $card)) {
                    $this->stats['Descartadas por senioridade/área']++;
                    $this->delay();
                    continue;
                }

                // Preserva o comportamento da NortJobs: quando a localização é
                // informada, exige Brasil; local remoto sem cidade pode continuar.
                $location = trim((string) ($card['location'] ?? ''));
                if ($location !== '' && !preg_match('/\\b(brasil|brazil)\\b/iu', $location)) {
                    $this->stats['Descartadas fora do Brasil']++;
                    $this->delay();
                    continue;
                }

                $jobs[$card['external_id']] = [
                    'title' => $card['title'],
                    'company' => $card['company'],
                    'description' => $detail['description'],
                    'location' => $card['location'],
                    'work_model' => $card['work_model'],
                    'employment_type' => $detail['employment_type'],
                    'salary' => $detail['salary'],
                    'application_url' => $detail['application_url'] ?? $card['detail_url'],
                    'external_id' => $card['external_id'],
                    'original_published_at' => $card['published_at'],
                ];

                $this->stats['Vagas de TI júnior enviadas']++;
                $this->delay();
            }

            $this->delay();
        }

        return array_values($jobs);
    }

    private function catalogPages(string $html, ?string $currentUrl = null): array
    {
        $currentUrl ??= $this->catalogUrl;
        $urls = [];

        // Segue apenas links de paginação do próprio domínio do catálogo.
        if (preg_match_all('~<a\\b[^>]*href=["\\']([^"\\']+)["\\'][^>]*>(.*?)</a>~is', $html, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $label = trim(strip_tags($match[2]));
                $href = html_entity_decode($match[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');

                if (!preg_match('/^(próxima|next|›|»|\\d+)$/iu', $label)) {
                    continue;
                }

                $url = $this->absoluteUrl($href, $currentUrl);
                if ($url === null) {
                    continue;
                }

                $baseHost = strtolower((string) parse_url($this->catalogUrl, PHP_URL_HOST));
                $linkHost = strtolower((string) parse_url($url, PHP_URL_HOST));
                if ($baseHost === '' || $linkHost !== $baseHost || $url === $currentUrl) {
                    continue;
                }

                if (!in_array($url, $urls, true)) {
                    $urls[] = $url;
                }
            }
        }

        return $urls;
    }

    private function parseCards(string $html): array
    {
        // Prioriza o HTML renderizado: os atributos data-* são mais estáveis
        // que a estrutura interna do payload Flight do Next.js.
        $htmlCards = $this->parseCardsFromHtml($html);
        if ($htmlCards !== []) {
            return $htmlCards;
        }

        // Fallback para versões que publiquem os cartões apenas em self.__next_f.
        // O catálogo Next.js serializa os cartões em self.__next_f.
        // Decodifica os segmentos Flight antes de extrair os atributos.
        $payload = $html;
        if (preg_match_all('~self\.__next_f\.push\(\[1,"((?:\\\\.|[^"\\\\])*)"\]\)~s', $html, $segments)) {
            $decoded = '';
            foreach ($segments[1] as $segment) {
                $value = json_decode('"' . $segment . '"');
                if (is_string($value)) {
                    $decoded .= $value;
                }
            }
            if ($decoded !== '') {
                $payload = $decoded;
            }
        }

        $cards = [];
        if (!preg_match_all('~"data-job-company":true,"children":"((?:\\\\.|[^"\\\\])*)".{0,5000}?"data-catalog-job":"([^"]+)".{0,1500}?"href":"([^"]+)".{0,500}?"children":\["((?:\\\\.|[^"\\\\])*)"~s', $payload, $matches, PREG_SET_ORDER)) {
            return [];
        }

        foreach ($matches as $match) {
            $company = $this->decodeString($match[1]);
            $externalId = trim($match[2]);
            $detailPath = $this->decodeString($match[3]);
            $title = $this->decodeString($match[4]);

            if ($company === '' || $externalId === '' || $title === '') {
                continue;
            }

            $cardStart = max(0, strpos($payload, '"data-catalog-job":"' . $externalId . '"') - 1500);
            $cardChunk = substr($payload, $cardStart, 6000);

            $publishedAt = null;
            if (preg_match('~"data-job-date":true,"dateTime":"([^"]+)"~', $cardChunk, $dateMatch)) {
                try {
                    $publishedAt = CarbonImmutable::parse($dateMatch[1])->toIso8601String();
                } catch (Throwable) {
                    $publishedAt = null;
                }
            }

            if ($publishedAt === null) {
                continue;
            }

            $location = null;
            if (preg_match('~"data-job-location":true.{0,800}?"children":"((?:\\\\.|[^"\\\\])*)"~s', $cardChunk, $locationMatch)) {
                $location = $this->decodeString($locationMatch[1]);
            }

            $workModel = null;
            if (preg_match('~"data-mode":"(remote|hybrid|onsite)"~', $cardChunk, $modeMatch)) {
                $workModel = match ($modeMatch[1]) {
                    'remote' => 'Remoto',
                    'hybrid' => 'Híbrido',
                    'onsite' => 'Presencial',
                };
            }

            $detailUrl = $this->absoluteUrl($detailPath, $this->catalogUrl);
            if ($detailUrl === null) {
                continue;
            }

            $cards[] = [
                'external_id' => $externalId,
                'company' => $company,
                'title' => $title,
                'published_at' => $publishedAt,
                'location' => $location,
                'work_model' => $workModel,
                'detail_url' => $detailUrl,
            ];
        }

        return $cards;
    }

    private function parseCardsFromHtml(string $html): array
    {
        if (!class_exists(\DOMDocument::class)) {
            return [];
        }

        $previous = libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $loaded = $dom->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (!$loaded) {
            return [];
        }

        $xpath = new \DOMXPath($dom);
        $markers = $xpath->query('//*[@data-catalog-job]');
        if (!$markers || $markers->length === 0) {
            return $this->parseVagasDevCards($xpath);
        }

        $cards = [];
        foreach ($markers as $marker) {
            if (!$marker instanceof \DOMElement) {
                continue;
            }

            $externalId = trim($marker->getAttribute('data-catalog-job'));
            if ($externalId === '') {
                continue;
            }

            // Sobe a árvore até encontrar o contêiner que reúne empresa e data.
            $container = $marker;
            for ($level = 0; $level < 8 && $container->parentNode instanceof \DOMElement; $level++) {
                $container = $container->parentNode;
                $companyNodes = $xpath->query('.//*[@data-job-company]', $container);
                $dateNodes = $xpath->query('.//*[@data-job-date]', $container);
                if (($companyNodes && $companyNodes->length > 0) && ($dateNodes && $dateNodes->length > 0)) {
                    break;
                }
            }

            $companyNode = $xpath->query('.//*[@data-job-company]', $container)?->item(0);
            $company = $companyNode ? $this->cleanText($companyNode->textContent) : '';

            $positionNode = $xpath->query('.//*[@data-catalog-position]', $container)?->item(0);
            $title = $positionNode ? $this->cleanText($positionNode->textContent) : '';

            $detailPath = '';
            if ($marker->hasAttribute('href')) {
                $detailPath = $marker->getAttribute('href');
            } else {
                $anchors = $xpath->query('.//a[@href]', $container);
                if ($anchors) {
                    foreach ($anchors as $anchor) {
                        $href = $anchor->getAttribute('href');
                        // NortJobs usa /pt-BR/vagas/; Vagas Dev usa /vaga/.
                        if (
                            str_contains($href, '/pt-BR/vagas/')
                            || preg_match('~/(?:vaga|job)/[^/?#]+~i', $href)
                        ) {
                            $detailPath = $href;
                            if ($title === '') {
                                $title = $this->cleanText($anchor->textContent);
                            }
                            break;
                        }
                    }
                }
            }

            if ($title === '' && $marker instanceof \DOMElement) {
                $title = $this->cleanText($marker->textContent);
            }

            $dateNode = $xpath->query('.//*[@data-job-date]', $container)?->item(0);
            $dateValue = '';
            if ($dateNode instanceof \DOMElement) {
                $dateValue = $dateNode->getAttribute('datetime')
                    ?: $dateNode->getAttribute('dateTime')
                    ?: $dateNode->getAttribute('data-date')
                    ?: $this->cleanText($dateNode->textContent);
            }

            if ($company === '' || $title === '' || $detailPath === '' || $dateValue === '') {
                continue;
            }

            try {
                $publishedAt = CarbonImmutable::parse($dateValue)->toIso8601String();
            } catch (Throwable) {
                continue;
            }

            $locationNode = $xpath->query('.//*[@data-job-location]', $container)?->item(0);
            $location = $locationNode ? $this->cleanText($locationNode->textContent) : null;

            $modeNode = $xpath->query('.//*[@data-mode]', $container)?->item(0);
            $mode = $modeNode instanceof \DOMElement ? strtolower($modeNode->getAttribute('data-mode')) : null;
            $workModel = match ($mode) {
                'remote' => 'Remoto',
                'hybrid' => 'Híbrido',
                'onsite' => 'Presencial',
                default => null,
            };

            $detailUrl = $this->absoluteUrl($detailPath, $this->catalogUrl);
            if ($detailUrl === null) {
                continue;
            }

            $cards[$externalId] = [
                'external_id' => $externalId,
                'company' => $company,
                'title' => $title,
                'published_at' => $publishedAt,
                'location' => $location,
                'work_model' => $workModel,
                'detail_url' => $detailUrl,
            ];
        }

        return array_values($cards);
    }

    /**
     * Parser de fallback para o catálogo Vagas Dev. Os cards públicos usam
     * links /vaga/{slug}; o agrupamento é recuperado pela árvore DOM, sem
     * depender dos atributos internos da NortJobs.
     */
    private function parseVagasDevCards(\DOMXPath $xpath): array
    {
        $anchors = $xpath->query('//a[@href]');
        if (!$anchors) {
            return [];
        }

        $cards = [];
        foreach ($anchors as $anchor) {
            if (!$anchor instanceof \DOMElement) {
                continue;
            }

            $href = $anchor->getAttribute('href');
            if (!preg_match('~/(?:vaga|job)/[^/?#]+~i', $href)) {
                continue;
            }

            $title = $this->cleanText($anchor->textContent);
            if ($title === '' || mb_strlen($title) < 4) {
                continue;
            }

            $container = $anchor;
            $containerText = $title;
            for ($level = 0; $level < 7 && $container->parentNode instanceof \DOMElement; $level++) {
                $container = $container->parentNode;
                $candidateText = $this->cleanText($container->textContent);
                if (
                    preg_match('/\\d{1,2} de (?:jan|fev|mar|abr|mai|jun|jul|ago|set|out|nov|dez)\\.? de \\d{4}/iu', $candidateText)
                    && mb_strlen($candidateText) < 1800
                ) {
                    $containerText = $candidateText;
                    break;
                }
            }

            if (!preg_match('/(\\d{1,2}) de (jan|fev|mar|abr|mai|jun|jul|ago|set|out|nov|dez)\\.? de (\\d{4})/iu', $containerText, $dateMatch)) {
                continue;
            }

            $month = [
                'jan' => 1, 'fev' => 2, 'mar' => 3, 'abr' => 4,
                'mai' => 5, 'jun' => 6, 'jul' => 7, 'ago' => 8,
                'set' => 9, 'out' => 10, 'nov' => 11, 'dez' => 12,
            ][mb_strtolower($dateMatch[2])] ?? null;
            if ($month === null) {
                continue;
            }

            try {
                $publishedAt = CarbonImmutable::create(
                    (int) $dateMatch[3],
                    $month,
                    (int) $dateMatch[1],
                    12,
                    0,
                    0
                )->toIso8601String();
            } catch (Throwable) {
                continue;
            }

            // Nos cards do Vagas Dev a empresa aparece antes da data.
            // cleanText normaliza espaços, por isso não se deve tentar dividir
            // o texto por quebras de linha depois da normalização.
            $company = '';
            if (preg_match(
                '/^(.+?)\\s+\\d{1,2} de (?:jan|fev|mar|abr|mai|jun|jul|ago|set|out|nov|dez)\\.? de \\d{4}/iu',
                $containerText,
                $companyMatch
            )) {
                $company = $this->cleanText($companyMatch[1]);
            }

            // Fallback se o HTML apresentar a data antes do nome da empresa.
            if ($company === '') {
                $withoutTitle = trim(str_replace($title, '', $containerText));
                $withoutDate = preg_replace(
                    '/\\d{1,2} de (?:jan|fev|mar|abr|mai|jun|jul|ago|set|out|nov|dez)\\.? de \\d{4}/iu',
                    '',
                    $withoutTitle
                ) ?? '';
                $company = trim(preg_replace(
                    '/\\b(remoto|h[ií]brido|presencial|ver vaga)\\b|[^,]+,\\s*[^,]+,\\s*(?:Brasil|Brazil)/iu',
                    '',
                    $withoutDate
                ) ?? '');
            }

            if ($company === '') {
                // O card pode ter textos concatenados pelo DOM. Não inventa
                // empresa: sem identificação, o registro não é importado.
                continue;
            }

            $location = null;
            if (preg_match('/([^|]{2,100},\\s*[^|]{2,100},\\s*(?:Brasil|Brazil))/iu', $containerText, $locationMatch)) {
                $location = trim($locationMatch[1]);
            }

            $workModel = null;
            if (preg_match('/\\b(remoto|h[ií]brido|presencial)\\b/iu', $containerText, $modelMatch)) {
                $workModel = match (mb_strtolower($modelMatch[1])) {
                    'remoto' => 'Remoto',
                    'híbrido', 'hibrido' => 'Híbrido',
                    'presencial' => 'Presencial',
                };
            }

            $detailUrl = $this->absoluteUrl($href, $this->catalogUrl);
            if ($detailUrl === null) {
                continue;
            }

            $path = (string) parse_url($detailUrl, PHP_URL_PATH);
            $externalId = basename($path);
            if ($externalId === '' || isset($cards[$externalId])) {
                continue;
            }

            $cards[$externalId] = [
                'external_id' => $externalId,
                'company' => $company,
                'title' => $title,
                'published_at' => $publishedAt,
                'location' => $location,
                'work_model' => $workModel,
                'detail_url' => $detailUrl,
            ];
        }

        return array_values($cards);
    }

    private function parseDetail(string $html, array $card): array
    {
        $description = '';
        if (preg_match('~<meta\s+name=["\']description["\']\s+content=["\']([^"\']+)["\']~i', $html, $match)) {
            $description = $this->cleanText(html_entity_decode($match[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        }

        // Quando o destino externo aparece como link no HTML, prioriza-o.
        $applicationUrl = null;
        if (preg_match_all('~<a\b([^>]*href=["\']([^"\']+)["\'][^>]*)>~i', $html, $links, PREG_SET_ORDER)) {
            foreach ($links as $link) {
                $attributes = $link[1];
                $href = html_entity_decode($link[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if (
                    preg_match('/data-catalog-cta=["\'](?:apply|continue_to_job)["\']/i', $attributes)
                    || preg_match('/aria-label=["\'][^"\']*(?:candidatar|acessar vaga)[^"\']*["\']/i', $attributes)
                ) {
                    $applicationUrl = $this->absoluteUrl($href, $card['detail_url']);
                    if ($applicationUrl !== null) {
                        break;
                    }
                }
            }
        }

        // Algumas versões da página publicam a descrição em metadados JSON.
        if (mb_strlen($description) < 80 && preg_match('~"description":"((?:\\\\.|[^"\\\\]){80,})"~s', $html, $match)) {
            $candidate = $this->decodeString($match[1]);
            if (mb_strlen($candidate) > mb_strlen($description)) {
                $description = $candidate;
            }
        }

        $employmentType = null;
        if (preg_match('~"employmentTypes":\["([^"]+)"~', $html, $match)) {
            $employmentType = match (strtoupper($match[1])) {
                'FULL_TIME' => 'Tempo integral',
                'PART_TIME' => 'Meio período',
                'CONTRACTOR' => 'Contrato',
                'TEMPORARY' => 'Temporário',
                default => null,
            };
        }

        $salary = null;
        if (preg_match('~"salary":\{"[^"]*from":([^,}]+)~', $html, $match) && is_numeric($match[1])) {
            $salary = $match[1];
        }

        // Next.js mantém os metadados dentro de strings JSON escapadas no HTML.
        $structured = str_replace('\\"', '"', $html);
        $isTech = preg_match('~"isTech":true~', $structured) === 1;
        $seniority = null;
        if (preg_match('~"attributes":\\{.{0,1200}?"seniority":"([^"]+)"~s', $structured, $seniorityMatch)) {
            $seniority = strtolower($seniorityMatch[1]);
        } elseif (preg_match('~"seniority":"(entry|junior|intern|mid|senior|lead|executive)"~', $structured, $seniorityMatch)) {
            $seniority = strtolower($seniorityMatch[1]);
        }

        // O Vagas Dev pode expor os campos em metadados JSON-LD ou em
        // conteúdo serializado do Next.js. Se os campos estruturados faltarem,
        // classifica pelo título/descrição e exige termos inequívocos.
        $classificationText = mb_strtolower($card['title'] . ' ' . $description);
        if (!$isTech) {
            $isTech = preg_match(
                '/\\b(software|desenvolvimento|desenvolvedor|desenvolvedora|developer|programador|programadora|programming|backend|back-end|frontend|front-end|full.?stack|php|laravel|\\.net|c#|java|javascript|typescript|python|golang|devops|cloud|infraestrutura|suporte tecnico|seguranca da informacao|qa engineer|quality assurance)\\b/u',
                $classificationText
            ) === 1;
        }
        if ($seniority === null && preg_match(
            '/\\b(junior|j[uú]nior|jr\\.?|entry[- ]level|entry level|early career)\\b/u',
            mb_strtolower($card['title'])
        )) {
            $seniority = 'junior';
        }

        return [
            'description' => $description !== '' ? $description : 'Consulte os detalhes da oportunidade e os requisitos diretamente na página da Nort.',
            'application_url' => $applicationUrl,
            'employment_type' => $employmentType,
            'salary' => $salary,
            'is_tech' => $isTech,
            'seniority' => $seniority,
        ];
    }

    private function isEligible(array $detail, array $card): bool
    {
        // Exige classificação explícita de tecnologia e nível inicial/júnior.
        // "intern" (estágio), pleno e níveis superiores são sempre descartados.
        if (($detail['is_tech'] ?? false) !== true) {
            return false;
        }

        if (!in_array($detail['seniority'] ?? null, ['entry', 'junior'], true)) {
            return false;
        }

        $text = $card['title'] . ' ' . $detail['description'];
        if (preg_match('/\b(est[aá]gio|intern(ship)?|pleno|mid[- ]level|s[eê]nior|senior|lead|staff|principal|especialista)\b/iu', $text)) {
            return false;
        }

        return true;
    }

    private function get(string $url): string
    {
        $maxAttempts = 4;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            $response = Http::timeout(30)
                ->withOptions(['verify' => $this->caBundle ?: true])
                ->withUserAgent('Mozilla/5.0 (compatible; TI-Vagas/1.0; +https://github.com/lgomesroc/ti-vagas)')
                ->accept('text/html,application/xhtml+xml')
                ->withHeaders(['Accept-Language' => 'pt-BR,pt;q=0.9,en;q=0.8'])
                ->get($url);

            if ($response->status() === 429 && $attempt < $maxAttempts) {
                $retryAfter = $response->header('Retry-After');
                $waitSeconds = is_numeric($retryAfter)
                    ? (int) $retryAfter
                    : (10 * (2 ** ($attempt - 1)));

                // Evita espera excessiva por cabeçalhos inválidos ou abusivos.
                $waitSeconds = max(1, min($waitSeconds, 120));

                Log::warning('NortJobs: limite de requisições atingido; aguardando antes de tentar novamente.', [
                    'source' => $this->sourceName,
                    'url' => $url,
                    'attempt' => $attempt,
                    'wait_seconds' => $waitSeconds,
                ]);

                sleep($waitSeconds);
                continue;
            }

            $response->throw();

            if (trim($response->body()) === '') {
                throw new RuntimeException('A Nort retornou uma página vazia.');
            }

            return $response->body();
        }

        throw new RuntimeException("A Nort continuou retornando HTTP 429 após {$maxAttempts} tentativas.");
    }

    private function absoluteUrl(string $href, string $baseUrl): ?string
    {
        $href = trim(html_entity_decode($href, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($href === '' || str_starts_with($href, 'javascript:') || str_starts_with($href, '#')) {
            return null;
        }

        if (str_starts_with($href, '//')) {
            return 'https:' . $href;
        }

        if (filter_var($href, FILTER_VALIDATE_URL)) {
            $scheme = strtolower((string) parse_url($href, PHP_URL_SCHEME));
            return in_array($scheme, ['http', 'https'], true) ? $href : null;
        }

        $scheme = parse_url($baseUrl, PHP_URL_SCHEME) ?: 'https';
        $host = parse_url($baseUrl, PHP_URL_HOST);
        if (!is_string($host) || $host === '') {
            return null;
        }

        if (str_starts_with($href, '/')) {
            return $scheme . '://' . $host . $href;
        }

        $basePath = (string) parse_url($baseUrl, PHP_URL_PATH);
        $directory = rtrim(dirname($basePath), '/');
        $path = ($directory === '' || $directory === '.') ? '/' . $href : $directory . '/' . $href;

        return $scheme . '://' . $host . '/' . ltrim($path, '/');
    }

    private function decodeString(string $value): string
    {
        $decoded = json_decode('"' . $value . '"');
        return is_string($decoded) ? $this->cleanText($decoded) : $this->cleanText($value);
    }

    private function cleanText(string $value): string
    {
        return trim(preg_replace('/\s+/u', ' ', strip_tags($value)) ?? '');
    }

    private function delay(): void
    {
        if ($this->requestDelayMs > 0) {
            usleep($this->requestDelayMs * 1000);
        }
    }
}
