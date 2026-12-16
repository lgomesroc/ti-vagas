<?php

namespace App\\Sources;

use App\\Contracts\\VacancySource;
use App\\Services\\VacancyLocationFilter;
use Carbon\\CarbonImmutable;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\\Support\\Facades\\Http;
use Illuminate\\Support\\Facades\\Log;
use Illuminate\\Support\\Str;
use RuntimeException;

class TagguiRhSource implements VacancySource
{
    private readonly VacancyLocationFilter $locationFilter;

    /** @var array<string,int|string> */
    private array $diagnostics = [];

    public function __construct(
        private readonly string $companyKey,
        private readonly string $companyName,
        private readonly string $listingUrl,
        private readonly int $maxJobs = 200,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'tagguirh:' . $this->companyKey;
    }

    /** @return array<string,int|string> */
    public function diagnostics(): array
    {
        return $this->diagnostics;
    }

    public function fetch(): iterable
    {
        $this->diagnostics = [
            'listing_bytes' => 0,
            'detail_pages' => 0,
            'vacancy_links_found' => 0,
            'vacancies_normalized' => 0,
        ];

        $html = $this->getPage($this->listingUrl);
        $this->diagnostics['listing_bytes'] = strlen($html);
        $urls = array_slice($this->extractVacancyUrls($html), 0, max(1, $this->maxJobs));
        $this->diagnostics['vacancy_links_found'] = count($urls);

        $vacancies = [];
        $seen = [];

        foreach ($urls as $url) {
            try {
                $detailHtml = $this->getPage($url);
                $this->diagnostics['detail_pages']++;
                $vacancy = $this->normalizeDetail($detailHtml, $url);

                if ($vacancy === null || isset($seen[$vacancy['external_id']])) {
                    continue;
                }

                $seen[$vacancy['external_id']] = true;
                $vacancies[] = $vacancy;
                $this->diagnostics['vacancies_normalized']++;
            } catch (\\Throwable $exception) {
                Log::warning('Falha ao consultar vaga no portal TagguiRH.', [
                    'company' => $this->companyName,
                    'url' => $url,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return $vacancies;
    }

    private function getPage(string $url): string
    {
        $response = Http::timeout(45)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)',
                'Accept' => 'text/html,application/xhtml+xml,application/ld+json',
            ])
            ->get($url);

        $response->throw();
        $html = $response->body();

        if (trim($html) === '') {
            throw new RuntimeException('O portal TagguiRH retornou conteúdo vazio.');
        }

        return $html;
    }

    /** @return list<string> */
    private function extractVacancyUrls(string $html): array
    {
        $xpath = $this->xpath($html);
        $nodes = $xpath->query('//a[@href]');
        if ($nodes === false) {
            return [];
        }

        $host = parse_url($this->listingUrl, PHP_URL_HOST);
        $urls = [];

        foreach ($nodes as $node) {
            if (!$node instanceof DOMElement) {
                continue;
            }

            $href = trim($node->getAttribute('href'));
            $absolute = $this->absoluteUrl($href, $this->listingUrl);
            if ($absolute === null) {
                continue;
            }

            $parts = parse_url($absolute);
            $path = $parts['path'] ?? '';

            // Somente páginas públicas de detalhe do próprio portal e do tenant configurado.
            if (
                ($parts['host'] ?? null) !== $host
                || !preg_match(
                    '~^/visualizar-vaga/' . preg_quote($this->companyKey, '~') . '/[0-9]+/?$~',
                    $path
                )
            ) {
                continue;
            }

            $urls[] = $absolute;
        }

        return array_values(array_unique($urls));
    }

    private function normalizeDetail(string $html, string $pageUrl): ?array
    {
        $xpath = $this->xpath($html);
        $heading = $xpath->query('//h1')?->item(0);
        $title = $heading instanceof DOMElement ? $this->cleanText($heading->textContent) : '';

        $bodyNode = $xpath->query('//body')?->item(0);
        $bodyText = $bodyNode instanceof DOMElement ? $this->cleanText($bodyNode->textContent) : '';

        if ($title === '' || $bodyText === '') {
            return null;
        }

        $publishedAt = $this->extractPublicationDate($html, $bodyText);
        if ($publishedAt === null) {
            Log::warning('TagguiRH: vaga sem data original de publicação verificável; oportunidade ignorada.', [
                'company' => $this->companyName,
                'title' => $title,
                'url' => $pageUrl,
            ]);
            return null;
        }

        $description = $this->extractDescription($bodyText);
        if (mb_strlen($description) < 80) {
            return null;
        }

        $summary = $this->extractSummary($bodyText);
        $workModel = $this->extractWorkModel($summary, $title, $description);
        $location = $this->extractLocation($summary, $workModel);

        if (!$this->locationFilter->isEligibleForCollection(
            $location,
            $title,
            $description,
            $workModel
        )) {
            return null;
        }

        $applicationUrl = $this->extractApplicationUrl($xpath, $pageUrl);
        $id = basename(rtrim(parse_url($pageUrl, PHP_URL_PATH) ?: $pageUrl, '/'));

        return [
            'title' => $title,
            'company' => $this->companyName,
            'description' => $description,
            'location' => $location,
            'work_model' => $workModel,
            'employment_type' => $this->extractEmploymentType($summary),
            'salary' => $this->extractSalary($bodyText),
            'application_url' => $applicationUrl,
            'external_id' => $this->name() . ':' . $id,
            'original_published_at' => $publishedAt,
        ];
    }

    private function extractPublicationDate(string $html, string $bodyText): ?string
    {
        $xpath = $this->xpath($html);
        foreach ([
            '//meta[@itemprop="datePosted"]/@content',
            '//meta[@name="datePosted"]/@content',
            '//time[@itemprop="datePosted"]/@datetime',
            '//time/@datetime',
        ] as $query) {
            $nodes = $xpath->query($query);
            if ($nodes !== false) {
                foreach ($nodes as $node) {
                    $date = $this->parseDate((string) $node->nodeValue);
                    if ($date !== null) {
                        return $date;
                    }
                }
            }
        }

        if (preg_match('/Publicada\\s+em\\s+(\\d{1,2})\\s+de\\s+([\\p{L}]+)\\s+de\\s+(\\d{4})/iu', $bodyText, $match)) {
            return $this->parsePortugueseDate((int) $match[1], $match[2], (int) $match[3]);
        }

        return null;
    }

    private function parseDate(string $value): ?string
    {
        try {
            return CarbonImmutable::parse($value, 'UTC')->toIso8601String();
        } catch (\\Throwable) {
            return null;
        }
    }

    private function parsePortugueseDate(int $day, string $monthName, int $year): ?string
    {
        $months = [
            'janeiro' => 1, 'fevereiro' => 2, 'marco' => 3, 'abril' => 4,
            'maio' => 5, 'junho' => 6, 'julho' => 7, 'agosto' => 8,
            'setembro' => 9, 'outubro' => 10, 'novembro' => 11, 'dezembro' => 12,
        ];
        $month = $months[Str::ascii(Str::lower($monthName))] ?? null;

        if ($month === null || !checkdate($month, $day, $year)) {
            return null;
        }

        return CarbonImmutable::create($year, $month, $day, 0, 0, 0, 'UTC')->toIso8601String();
    }

    private function extractDescription(string $bodyText): string
    {
        $start = mb_stripos($bodyText, 'Sobre a vaga');
        if ($start === false) {
            return mb_substr($bodyText, 0, 12000);
        }

        $content = mb_substr($bodyText, $start + mb_strlen('Sobre a vaga'));
        $endings = ['Benefícios', 'Etapas do Processo Seletivo', 'Faixa Salarial', 'Detalhes da vaga', 'Publicado por'];
        $end = null;

        foreach ($endings as $ending) {
            $position = mb_stripos($content, $ending);
            if ($position !== false && ($end === null || $position < $end)) {
                $end = $position;
            }
        }

        if ($end !== null) {
            $content = mb_substr($content, 0, $end);
        }

        return trim(mb_substr($content, 0, 12000));
    }

    private function extractSummary(string $bodyText): string
    {
        if (!preg_match('/Publicada\\s+em\\s+\\d{1,2}\\s+de\\s+[\\p{L}]+\\s+de\\s+\\d{4}/iu', $bodyText, $match, PREG_OFFSET_CAPTURE)) {
            return mb_substr($bodyText, 0, 500);
        }

        $offset = $match[0][1] + strlen($match[0][0]);
        return mb_substr($bodyText, $offset, 350);
    }

    private function extractWorkModel(string $summary, string $title, string $description): ?string
    {
        if (preg_match('/\\bRemoto\\b/iu', $summary)) {
            return 'Remoto';
        }
        if (preg_match('/\\bH[ií]brido\\b/iu', $summary)) {
            return 'Híbrido';
        }
        if (preg_match('/\\bPresencial\\b/iu', $summary)) {
            return 'Presencial';
        }

        return $this->locationFilter->classifyWorkModel($title, null, $description);
    }

    private function extractLocation(string $summary, ?string $workModel): ?string
    {
        if ($workModel === 'Remoto') {
            return 'Remoto, Brasil';
        }

        if (preg_match('/([\\p{L}][\\p{L} .\\'-]{1,55}\\s*-\\s*[A-Z]{2})\\s+(?:Presencial|H[ií]brido)/u', $summary, $match)) {
            return trim($match[1]) . ', Brasil';
        }

        return null;
    }

    private function extractEmploymentType(string $summary): ?string
    {
        if (preg_match('/\\b(CLT|PJ|Tempor[aá]rio|Est[aá]gio|Jovem Aprendiz)\\b/iu', $summary, $match)) {
            return Str::lower($match[1]) === 'clt' ? 'CLT' : $match[1];
        }

        return null;
    }

    private function extractSalary(string $bodyText): ?string
    {
        if (preg_match('/R\\$\\s*[\\d.]+(?:,\\d{2})?(?:\\s*(?:a|até|-)\\s*R?\\$?\\s*[\\d.]+(?:,\\d{2})?)?/iu', $bodyText, $match)) {
            return trim($match[0]);
        }

        return null;
    }

    private function extractApplicationUrl(DOMXPath $xpath, string $pageUrl): string
    {
        $nodes = $xpath->query('//a[@href]');
        if ($nodes !== false) {
            foreach ($nodes as $node) {
                if (!$node instanceof DOMElement) {
                    continue;
                }

                if (preg_match('/candidatar-se/i', $this->cleanText($node->textContent))) {
                    return $this->absoluteUrl($node->getAttribute('href'), $pageUrl) ?? $pageUrl;
                }
            }
        }

        return $pageUrl;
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
            throw new RuntimeException('Não foi possível interpretar o HTML do portal TagguiRH.');
        }

        return new DOMXPath($document);
    }

    private function absoluteUrl(string $url, string $baseUrl): ?string
    {
        $url = trim($url);
        if ($url === '' || str_starts_with($url, 'javascript:') || str_starts_with($url, '#')) {
            return null;
        }

        if (preg_match('~^https?://~i', $url)) {
            return $url;
        }

        if (str_starts_with($url, '//')) {
            return 'https:' . $url;
        }

        $parts = parse_url($baseUrl);
        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return null;
        }

        $origin = $parts['scheme'] . '://' . $parts['host'];
        if (str_starts_with($url, '/')) {
            return $origin . $url;
        }

        return $origin . rtrim(dirname($parts['path'] ?? '/'), '/') . '/' . $url;
    }

    private function cleanText(string $value): string
    {
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\\s+/u', ' ', $value) ?? '');
    }
}
