<?php

namespace App\Sources;

use App\Contracts\VacancySource;
use App\Services\VacancyLocationFilter;
use Carbon\CarbonImmutable;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class OwnCareerPageSource implements VacancySource
{
    private readonly VacancyLocationFilter $locationFilter;

    /** @var array<string,int|string> */
    private array $diagnostics = [];

    public function __construct(
        private readonly string $companyKey,
        private readonly string $companyName,
        private readonly string $url,
        private readonly ?string $caBundle = null,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'career-page:' . $this->companyKey;
    }

    /**
     * Explica um resultado vazio: página baixada, links de detalhe, vagas
     * estruturadas encontradas e quantas passaram na normalização.
     *
     * @return array<string,int|string>
     */
    public function diagnostics(): array
    {
        return $this->diagnostics;
    }

    public function fetch(): iterable
    {
        $this->diagnostics = [
            'html_bytes' => 0, 'detail_pages' => 0, 'job_postings_found' => 0,
            'postings_normalized' => 0, 'page_title' => '',
        ];

        $html = $this->getPage($this->url);
        $this->diagnostics['html_bytes'] = strlen($html);
        $this->diagnostics['page_title'] = preg_match('~<title[^>]*>(.*?)</title>~is', $html, $titleMatch)
            ? mb_substr(trim(html_entity_decode(strip_tags($titleMatch[1]))), 0, 80)
            : '';
        $pages = [$this->url => $html];

        // Se a oportunidade tiver uma página própria, consultá-la também.
        foreach ($this->extractDetailUrls($html) as $detailUrl) {
            if ($detailUrl === $this->url || isset($pages[$detailUrl])) {
                continue;
            }

            try {
                $pages[$detailUrl] = $this->getPage($detailUrl);
                $this->diagnostics['detail_pages']++;
            } catch (\Throwable $exception) {
                Log::warning('Falha ao abrir página de detalhes de carreira.', [
                    'company' => $this->companyName,
                    'url' => $detailUrl,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        $vacancies = [];
        $seen = [];

        foreach ($pages as $pageUrl => $pageHtml) {
            foreach ($this->extractJobPostings($pageHtml) as $posting) {
                $this->diagnostics['job_postings_found']++;
                $vacancy = $this->normalizePosting($posting, $pageUrl);

                if ($vacancy !== null) {
                    $this->diagnostics['postings_normalized']++;
                    $key = $vacancy['external_id'];
                    if (!isset($seen[$key])) {
                        $seen[$key] = true;
                        $vacancies[] = $vacancy;
                    }
                }
            }
        }

        // O portal da 3CORP publica os detalhes em páginas próprias
        // /candidatar-a-vaga/{id}, sem JSON-LD JobPosting.
        if ($this->companyKey === '3corp-technology') {
            foreach ($pages as $pageUrl => $pageHtml) {
                if (!preg_match('~/vaga-de-emprego/[^/]+/\\d+/?$~', parse_url($pageUrl, PHP_URL_PATH) ?? '')) {
                    continue;
                }

                $vacancy = $this->extract3CorpVacancy($pageHtml, $pageUrl);
                if ($vacancy !== null && !isset($seen[$vacancy['external_id']])) {
                    $seen[$vacancy['external_id']] = true;
                    $vacancies[] = $vacancy;
                }
            }
        }

        // A Ratto publica vagas em páginas individuais, sem JSON-LD JobPosting.
        if ($this->companyKey === 'ratto') {
            foreach ($pages as $pageUrl => $pageHtml) {
                if (!preg_match('~/vagas/[^/]+/?$~', parse_url($pageUrl, PHP_URL_PATH) ?? '')) {
                    continue;
                }

                $vacancy = $this->extractRattoVacancy($pageHtml, $pageUrl);
                if ($vacancy !== null && !isset($seen[$vacancy['external_id']])) {
                    $seen[$vacancy['external_id']] = true;
                    $vacancies[] = $vacancy;
                }
            }
        }

        // Talklink publica a oportunidade diretamente na página /vagas,
        // sem necessariamente fornecer uma URL individual ou JSON-LD.
        if ($this->companyKey === 'talklink') {
            $talklinkVacancy = $this->extractTalklinkVacancy(
                $html,
                $this->url
            );

            if ($talklinkVacancy !== null) {
                $key = $talklinkVacancy['external_id'];
                if (!isset($seen[$key])) {
                    $vacancies[] = $talklinkVacancy;
                }
            }
        }

        return $vacancies;
    }

    private function getPage(string $url): string
    {
        $response = Http::timeout(45)
            ->withOptions(['verify' => $this->caBundle ?: true])
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)',
                'Accept' => 'text/html,application/xhtml+xml,application/ld+json',
            ])
            ->get($url);

        $response->throw();

        $html = $response->body();

        if (trim($html) === '') {
            throw new RuntimeException(
                "A página de carreira de {$this->companyName} retornou conteúdo vazio."
            );
        }

        return $html;
    }

    private function extractDetailUrls(string $html): array
    {
        $xpath = $this->xpath($html);
        $nodes = $xpath->query('//a[@href]');

        if ($nodes === false) {
            return [];
        }

        $urls = [];

        foreach ($nodes as $node) {
            if (!$node instanceof DOMElement) {
                continue;
            }

            $label = $this->cleanText($node->textContent);
            $href = trim($node->getAttribute('href'));

            if (
                $href === ''
                || !preg_match('/vaga|oportunidade|career|job|position/i', $label . ' ' . $href)
            ) {
                continue;
            }

            $absolute = $this->absoluteUrl($href, $this->url);

            if ($absolute !== null && parse_url($absolute, PHP_URL_HOST) === parse_url($this->url, PHP_URL_HOST)) {
                $urls[] = $absolute;
            }
        }

        return array_values(array_unique($urls));
    }

    private function extractJobPostings(string $html): array
    {
        $xpath = $this->xpath($html);
        $scripts = $xpath->query(
            '//script[contains(translate(@type, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz"), "ld+json")]'
        );

        if ($scripts === false) {
            return [];
        }

        $postings = [];

        foreach ($scripts as $script) {
            $decoded = json_decode(
                html_entity_decode($script->textContent ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                true
            );

            if (is_array($decoded)) {
                $this->findJobPostings($decoded, $postings);
            }
        }

        return $postings;
    }

    private function findJobPostings(array $data, array &$postings): void
    {
        $type = $data['@type'] ?? null;

        if (
            $type === 'JobPosting'
            || (is_array($type) && in_array('JobPosting', $type, true))
        ) {
            $postings[] = $data;
            return;
        }

        foreach ($data as $value) {
            if (is_array($value)) {
                if (array_is_list($value)) {
                    foreach ($value as $item) {
                        if (is_array($item)) {
                            $this->findJobPostings($item, $postings);
                        }
                    }
                } else {
                    $this->findJobPostings($value, $postings);
                }
            }
        }
    }

    private function normalizePosting(array $posting, string $pageUrl): ?array
    {
        $title = $this->cleanText($this->scalar($posting['title'] ?? null));
        $description = $this->cleanDescription($this->scalar($posting['description'] ?? null));
        $publishedAt = $this->extractPublicationDate($pageUrl, $posting);

        if ($title === '' || $description === '') {
            return null;
        }

        if ($publishedAt === null) {
            Log::warning('Vaga encontrada sem data original de publicação; não será importada.', [
                'company' => $this->companyName,
                'title' => $title,
                'url' => $pageUrl,
            ]);
            return null;
        }

        $location = $this->extractLocation($posting);
        $jobLocationType = $posting['jobLocationType'] ?? null;
        $isTelecommute = is_string($jobLocationType)
            ? Str::upper(trim($jobLocationType)) === 'TELECOMMUTE'
            : (is_array($jobLocationType) && in_array('TELECOMMUTE', array_map(
                static fn ($type) => is_string($type) ? Str::upper(trim($type)) : '',
                $jobLocationType
            ), true));

        // Schema.org informa explicitamente trabalho remoto por jobLocationType.
        // A elegibilidade geográfica continua validando se a oportunidade aceita o Brasil.
        $workModel = $isTelecommute
            ? 'Remoto'
            : $this->locationFilter->classifyWorkModel(
                $title,
                $location,
                $description
            );

        if (!$this->locationFilter->isEligibleForCollection(
            $location,
            $title,
            $description,
            $workModel
        )) {
            return null;
        }

        $id = $this->scalar($posting['identifier']['value'] ?? null)
            ?: $this->scalar($posting['identifier'] ?? null)
            ?: $this->scalar($posting['url'] ?? null)
            ?: $pageUrl;

        return [
            'title' => $title,
            'company' => $this->resolveCompanyName($posting, $title),
            'description' => $description,
            'location' => $location !== '' ? $location : null,
            'work_model' => $workModel,
            'employment_type' => $this->normalizeEmploymentType($posting['employmentType'] ?? null),
            'salary' => $this->extractSalary($posting['baseSalary'] ?? null),
            'application_url' => $this->absoluteUrl(
                $this->scalar($posting['url'] ?? null),
                $pageUrl
            ) ?? $pageUrl,
            'external_id' => $this->name() . ':' . Str::slug($id),
            'original_published_at' => $publishedAt,
        ];
    }

    /**
     * O Portal de Talentos Senior reúne vagas de diferentes empresas do grupo.
     * Mantém uma única coleta, mas separa CIGAM quando a própria vaga identifica
     * explicitamente a marca no título ou na organização estruturada.
     */
    private function resolveCompanyName(array $posting, string $title): string
    {
        if ($this->companyKey !== 'senior-sistemas') {
            return $this->companyName;
        }

        $organization = $posting['hiringOrganization']['name']
            ?? $posting['hiringOrganization']
            ?? null;
        $organizationName = $this->cleanText($this->scalar($organization));

        if (
            preg_match('/\\bCIGAM\\b/iu', $title) === 1
            || preg_match('/\\bCIGAM\\b/iu', $organizationName) === 1
        ) {
            return 'CIGAM';
        }

        return $this->companyName;
    }

    private function extract3CorpVacancy(string $html, string $pageUrl): ?array
    {
        $xpath = $this->xpath($html);
        $heading = $xpath->query('//h1 | //h2')?->item(0);
        $title = $heading instanceof DOMElement
            ? $this->cleanText($heading->textContent)
            : '';

        if ($title === '' || preg_match('/^(candidatar|vagas disponíveis|trabalhe conosco)$/iu', $title)) {
            $titleNode = $xpath->query('//title')?->item(0);
            $title = $titleNode instanceof DOMElement
                ? $this->cleanText(preg_replace('/\\s*[|–-]\\s*3CORP.*$/iu', '', $titleNode->textContent) ?? '')
                : '';
        }

        $body = $xpath->query('//main')?->item(0) ?? $xpath->query('//body')?->item(0);
        $description = $body instanceof DOMElement
            ? $this->cleanDescription($body->ownerDocument?->saveHTML($body) ?: $body->textContent)
            : '';

        if ($title === '' || mb_strlen($description) < 80) {
            return null;
        }

        $publishedAt = null;
        if (preg_match('/\\bDesde\\s*:\\s*(\\d{1,2}\\/\\d{1,2}\\/\\d{4})/iu', $description, $dateMatch)) {
            $publishedAt = $this->extractPublicationDate($pageUrl, [], '<div>Desde: ' . $dateMatch[1] . '</div>');
        }

        if ($publishedAt === null) {
            Log::warning('3CORP: página de vaga sem data original verificável; oportunidade ignorada.', [
                'url' => $pageUrl,
                'title' => $title,
            ]);
            return null;
        }

        $location = '';
        foreach (['Santana de Parnaíba', 'São Paulo', 'Brasília', 'Rio de Janeiro'] as $city) {
            if (mb_stripos($description, $city) !== false) {
                $location = $city . ', Brasil';
                break;
            }
        }

        $workModel = $this->locationFilter->classifyWorkModel($title, $location, $description);
        if (!$this->locationFilter->isEligibleForCollection($location, $title, $description, $workModel)) {
            return null;
        }

        return [
            'title' => $title,
            'company' => $this->companyName,
            'description' => $description,
            'location' => $location !== '' ? $location : null,
            'work_model' => $workModel,
            'employment_type' => null,
            'salary' => null,
            'application_url' => $pageUrl,
            'external_id' => $this->name() . ':' . Str::slug(basename(rtrim($pageUrl, '/'))),
            'original_published_at' => $publishedAt,
        ];
    }

    private function extractRattoVacancy(string $html, string $pageUrl): ?array
    {
        $xpath = $this->xpath($html);
        $heading = $xpath->query('//main//h1 | //h1')?->item(0);
        $title = $heading instanceof DOMElement
            ? $this->cleanText($heading->textContent)
            : '';

        $main = $xpath->query('//main')?->item(0) ?? $xpath->query('//body')?->item(0);
        $description = $main instanceof DOMElement
            ? $this->cleanText($main->textContent)
            : '';

        if ($title === '' || mb_strlen($description) < 150) {
            return null;
        }

        if (!preg_match('/\bPublicada\s+em\s+(\d{1,2}\/\d{1,2}\/\d{4})/iu', $description, $dateMatch)) {
            Log::warning('Ratto: vaga encontrada sem data original de publicação verificável.', [
                'url' => $pageUrl,
                'title' => $title,
            ]);
            return null;
        }

        $publishedAt = $this->extractPublicationDate(
            $pageUrl,
            [],
            '<div>Publicada em ' . $dateMatch[1] . '</div>'
        );

        if ($publishedAt === null) {
            return null;
        }

        $location = 'Remoto, Brasil';
        $workModel = $this->locationFilter->classifyWorkModel($title, $location, $description);

        if (!$this->locationFilter->isEligibleForCollection($location, $title, $description, $workModel)) {
            return null;
        }

        return [
            'title' => $title,
            'company' => $this->companyName,
            'description' => $description,
            'location' => $location,
            'work_model' => $workModel,
            'employment_type' => stripos($description, 'PJ') !== false ? 'PJ' : null,
            'salary' => null,
            'application_url' => $pageUrl,
            'external_id' => $this->name() . ':' . Str::slug(basename(rtrim($pageUrl, '/'))),
            'original_published_at' => $publishedAt,
        ];
    }

    private function extractTalklinkVacancy(string $html, string $pageUrl): ?array
    {
        $xpath = $this->xpath($html);
        $heading = $xpath->query(
            '//*[self::h1 or self::h2 or self::h3 or self::h4][contains(translate(normalize-space(.), "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz"), "suporte técnico ao cliente")]'
        )?->item(0);

        if (!$heading instanceof DOMElement) {
            return null;
        }

        $title = $this->cleanText($heading->textContent);
        $container = $heading->parentNode;

        // Sobe alguns níveis para capturar atividades, requisitos e benefícios.
        for ($i = 0; $i < 4 && $container?->parentNode !== null; $i++) {
            if ($container instanceof DOMElement && mb_strlen($container->textContent) > 250) {
                break;
            }
            $container = $container->parentNode;
        }

        $description = $this->cleanText(
            $container?->textContent ?? $heading->textContent
        );
        $vacancyHtml = $container !== null
            ? ($container->ownerDocument?->saveHTML($container) ?: '')
            : '';

        if ($title === '' || mb_strlen($description) < 100) {
            return null;
        }

        // Verifica primeiro a própria página e seus metadados; se existir
        // uma URL individual descoberta, ela também já foi consultada acima.
        // Examina somente o bloco da oportunidade. Metadados globais da
        // página podem representar a publicação do site, não desta vaga.
        $publishedAt = $this->extractPublicationDate(
            $pageUrl,
            [],
            $vacancyHtml
        );

        if ($publishedAt === null) {
            Log::warning('Talklink: vaga Suporte Técnico ao Cliente encontrada, mas sem data original de publicação verificável.', [
                'url' => $pageUrl,
            ]);
            return null;
        }

        // O endereço da empresa no rodapé não comprova o local de trabalho
        // desta vaga; não inferir a localização a partir dele.
        $location = '';
        $workModel = $this->locationFilter->classifyWorkModel(
            $title,
            $location,
            $description
        );

        if (!$this->locationFilter->isEligibleForCollection(
            $location,
            $title,
            $description,
            $workModel
        )) {
            return null;
        }

        return [
            'title' => $title,
            'company' => $this->companyName,
            'description' => $description,
            'location' => $location,
            'work_model' => $workModel,
            'employment_type' => null,
            'salary' => null,
            'application_url' => $pageUrl,
            'external_id' => $this->name() . ':suporte-tecnico-ao-cliente',
            'original_published_at' => $publishedAt,
        ];
    }

    private function extractPublicationDate(
        string $pageUrl,
        array $posting = [],
        ?string $html = null
    ): ?string {
        $candidates = [
            $posting['datePosted'] ?? null,
        ];

        if ($html === null) {
            // O chamador pode fornecer o HTML para inspecionar os metadados.
            $html = '';
        }

        if ($html !== '') {
            $xpath = $this->xpath($html);

            // Only consume metadata explicitly tied to a job posting.
            // Generic page/article dates can make an old vacancy look new.
            foreach ([
                '//meta[@itemprop="datePosted"]/@content',
                '//meta[@name="datePosted"]/@content',
                '//time[@itemprop="datePosted"]/@datetime',
            ] as $query) {
                $nodes = $xpath->query($query);
                if ($nodes !== false) {
                    foreach ($nodes as $node) {
                        $candidates[] = $node->nodeValue;
                    }
                }
            }

            $visibleText = $this->cleanText(
                $xpath->query('//body')?->item(0)?->textContent ?? ''
            );

            if (preg_match_all(
                '/(?:vaga\s+publicad[oa]\s*(?:em|:)|publica[çc][ãa]o\s+da\s+vaga\s*(?:em|:)|publicad[oa]\s+em|desde\s*:)\s*(\d{1,2}[\/.-]\d{1,2}[\/.-]\d{2,4})/iu',
                $visibleText,
                $matches
            )) {
                foreach ($matches[1] as $date) {
                    $candidates[] = $date;
                }
            }
        }

        foreach ($candidates as $candidate) {
            if (!is_string($candidate) || trim($candidate) === '') {
                continue;
            }

            try {
                if (preg_match('/^\d{1,2}[\/.-]\d{1,2}[\/.-]\d{2,4}$/', trim($candidate))) {
                    $date = str_replace(['.', '-'], '/', trim($candidate));
                    foreach (['!d/m/Y', '!d/m/y'] as $format) {
                        $parsed = CarbonImmutable::createFromFormat($format, $date, 'UTC');
                        if ($parsed !== false) {
                            return $parsed->toIso8601String();
                        }
                    }
                    continue;
                }

                return CarbonImmutable::parse($candidate, 'UTC')->toIso8601String();
            } catch (\Throwable) {
                continue;
            }
        }

        return null;
    }

    private function extractLocation(array $posting): string
    {
        $locations = $posting['jobLocation'] ?? [];
        if (isset($locations['address'])) {
            $locations = [$locations];
        }

        if (!is_array($locations)) {
            return '';
        }

        foreach ($locations as $place) {
            if (!is_array($place)) {
                continue;
            }
            $address = $place['address'] ?? [];
            if (!is_array($address)) {
                continue;
            }

            $parts = array_filter([
                $this->scalar($address['addressLocality'] ?? null),
                $this->scalar($address['addressRegion'] ?? null),
                $this->scalar($address['addressCountry'] ?? null),
            ]);

            if ($parts !== []) {
                return implode(', ', $parts);
            }
        }

        return '';
    }

    private function normalizeEmploymentType(mixed $value): ?string
    {
        if (is_array($value)) {
            $value = implode(', ', array_filter($value, 'is_string'));
        }

        if (!is_string($value) || trim($value) === '') {
            return null;
        }

        return match (Str::upper(trim($value))) {
            'FULL_TIME' => 'Tempo integral',
            'PART_TIME' => 'Meio período',
            'CONTRACTOR' => 'Contrato',
            'TEMPORARY' => 'Temporário',
            'INTERN' => 'Estágio',
            default => trim($value),
        };
    }

    private function extractSalary(mixed $salary): ?string
    {
        if (!is_array($salary)) {
            return null;
        }

        $value = $salary['value'] ?? null;
        if (is_array($value)) {
            $min = $value['minValue'] ?? null;
            $max = $value['maxValue'] ?? null;
            if (is_numeric($min) && is_numeric($max)) {
                return $min . ' - ' . $max;
            }
            if (is_numeric($min)) {
                return (string) $min;
            }
            if (is_numeric($max)) {
                return (string) $max;
            }
        }

        return null;
    }

    private function scalar(mixed $value): string
    {
        if (is_array($value)) {
            $value = $value['name'] ?? $value['value'] ?? $value['@value'] ?? '';
        }

        return is_scalar($value) ? trim((string) $value) : '';
    }

    private function cleanDescription(string $value): string
    {
        $value = preg_replace('~<(script|style)\b[^>]*>.*?</\1>~is', ' ', $value);
        $value = preg_replace('~</(p|div|li|br|h[1-6])\s*>~i', "\n", $value);
        return $this->cleanText(strip_tags($value));
    }

    private function cleanText(string $value): string
    {
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $value) ?? '');
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $loaded = $document->loadHTML(
            '<?xml encoding="UTF-8">' . $html,
            LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (!$loaded) {
            throw new RuntimeException('Não foi possível interpretar o HTML da página de carreira.');
        }

        return new DOMXPath($document);
    }

    private function absoluteUrl(?string $url, string $baseUrl): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        if (str_starts_with($url, 'https://') || str_starts_with($url, 'http://')) {
            return $url;
        }

        $parts = parse_url($baseUrl);
        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return null;
        }

        if (str_starts_with($url, '//')) {
            return $parts['scheme'] . ':' . $url;
        }

        $origin = $parts['scheme'] . '://' . $parts['host'];
        if (str_starts_with($url, '/')) {
            return $origin . $url;
        }

        $path = $parts['path'] ?? '/';
        return $origin . rtrim(dirname($path), '/') . '/' . $url;
    }
}
