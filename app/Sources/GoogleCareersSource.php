<?php

namespace App\Sources;

use App\Contracts\VacancySource;
use App\Services\VacancyLocationFilter;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class GoogleCareersSource implements VacancySource
{
    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly string $companyName = 'Google',
        private readonly string $baseUrl = 'https://www.google.com/about/careers/applications/jobs/results',
        private readonly ?string $caBundle = null,
        private readonly int $maxPages = 5,
        private readonly int $maxJobs = 150,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'google-careers';
    }

    public function fetch(): iterable
    {
        $detailUrls = [];
        $processed = 0;

        for ($page = 0; $page < $this->maxPages && $processed < $this->maxJobs; $page++) {
            $url = $this->listingUrl($page);

            try {
                $html = $this->getPage($url);
            } catch (\Throwable $exception) {
                if ($page === 0) {
                    throw $exception;
                }

                Log::warning('Google Careers: falha ao consultar página de resultados.', [
                    'url' => $url,
                    'error' => $exception->getMessage(),
                ]);
                break;
            }

            $urls = $this->extractDetailUrls($html);
            if ($urls === []) {
                break;
            }

            foreach ($urls as $detailUrl) {
                if (!isset($detailUrls[$detailUrl]) && $processed < $this->maxJobs) {
                    $detailUrls[$detailUrl] = true;
                    $processed++;
                }
            }

            if (count($urls) < 20) {
                break;
            }
        }

        $vacancies = [];
        foreach (array_keys($detailUrls) as $detailUrl) {
            try {
                $vacancy = $this->extractVacancy($this->getPage($detailUrl), $detailUrl);
            } catch (\Throwable $exception) {
                Log::warning('Google Careers: falha ao consultar detalhes da vaga.', [
                    'url' => $detailUrl,
                    'error' => $exception->getMessage(),
                ]);
                continue;
            }

            if ($vacancy !== null) {
                $vacancies[] = $vacancy;
            }
        }

        return $vacancies;
    }

    private function listingUrl(int $page): string
    {
        return $this->baseUrl . '?' . http_build_query([
            'location' => 'Brazil',
            'page' => $page,
        ]);
    }

    private function getPage(string $url): string
    {
        $response = Http::timeout(45)
            ->withOptions(['verify' => $this->caBundle ?: true])
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)',
                'Accept' => 'text/html,application/xhtml+xml',
            ])
            ->get($url);

        $response->throw();
        $html = $response->body();

        if (trim($html) === '') {
            throw new RuntimeException('Google Careers retornou uma página vazia.');
        }

        return $html;
    }

    private function extractDetailUrls(string $html): array
    {
        $xpath = $this->xpath($html);
        $nodes = $xpath->query('//a[@href]');
        $urls = [];

        if ($nodes === false) {
            return [];
        }

        foreach ($nodes as $node) {
            if (!$node instanceof DOMElement) {
                continue;
            }

            $href = trim($node->getAttribute('href'));
            if (!preg_match('~^https?://www\.google\.com/about/careers/applications/jobs/results/\d+-|^/about/careers/applications/jobs/results/\d+-~', $href)) {
                continue;
            }

            $absolute = $this->absoluteUrl($href);
            if ($absolute !== null) {
                $urls[] = $absolute;
            }
        }

        return array_values(array_unique($urls));
    }

    private function extractVacancy(string $html, string $url): ?array
    {
        $xpath = $this->xpath($html);
        $heading = $xpath->query('//h1')?->item(0);
        $title = $heading instanceof DOMElement ? $this->cleanText($heading->textContent) : '';

        if ($title === '') {
            return null;
        }

        $posting = $this->extractJobPostingJsonLd($xpath);
        $body = $xpath->query('//main')?->item(0) ?? $xpath->query('//body')?->item(0);
        $bodyText = $body instanceof DOMElement ? $this->cleanText($body->textContent) : '';
        $description = $this->cleanText($posting['description'] ?? $bodyText);

        // Google Careers nem sempre expõe a data no conteúdo visível. Só importar
        // quando a data original vier explicitamente no JobPosting estruturado.
        $publishedAt = trim((string) ($posting['datePosted'] ?? ''));
        if ($publishedAt === '') {
            Log::warning('Google Careers: vaga sem datePosted verificável; importação bloqueada.', [
                'title' => $title,
                'url' => $url,
            ]);
            return null;
        }

        $location = $this->extractLocation($posting, $bodyText);
        $workModel = $this->locationFilter->classifyWorkModel($title, $location, $description);

        if (!$this->locationFilter->isEligibleForCollection(
            $location,
            $title,
            $description,
            $workModel
        )) {
            return null;
        }

        $id = $this->extractJobId($url);
        if ($id === '') {
            return null;
        }

        return [
            'title' => $title,
            'company' => $this->companyName,
            'description' => $description,
            'location' => $location !== '' ? $location : null,
            'work_model' => $workModel,
            'employment_type' => $this->normalizeEmploymentType($posting['employmentType'] ?? null),
            'salary' => null,
            'application_url' => $url,
            'external_id' => 'google-careers:' . $id,
            'original_published_at' => $publishedAt,
        ];
    }

    private function extractJobPostingJsonLd(DOMXPath $xpath): array
    {
        $scripts = $xpath->query('//script[contains(translate(@type, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz"), "ld+json")]');
        if ($scripts === false) {
            return [];
        }

        foreach ($scripts as $script) {
            $decoded = json_decode($script->textContent ?? '', true);
            if (!is_array($decoded)) {
                continue;
            }

            $posting = $this->findJobPosting($decoded);
            if ($posting !== []) {
                return $posting;
            }
        }

        return [];
    }

    private function findJobPosting(array $data): array
    {
        $type = $data['@type'] ?? null;
        if ($type === 'JobPosting' || (is_array($type) && in_array('JobPosting', $type, true))) {
            return $data;
        }

        foreach ($data as $value) {
            if (is_array($value)) {
                $found = $this->findJobPosting($value);
                if ($found !== []) {
                    return $found;
                }
            }
        }

        return [];
    }

    private function extractLocation(array $posting, string $bodyText): string
    {
        $address = $posting['jobLocation']['address'] ?? null;
        if (is_array($address)) {
            $parts = array_filter([
                $address['addressLocality'] ?? null,
                $address['addressRegion'] ?? null,
                $address['addressCountry'] ?? null,
            ]);
            if ($parts !== []) {
                return implode(', ', $parts);
            }
        }

        if (preg_match('/Google\s+place\s+(.+?)\s+bar_chart/isu', $bodyText, $match)) {
            return trim($match[1]);
        }

        return '';
    }

    private function extractJobId(string $url): string
    {
        return preg_match('~/results/(\d+)-~', $url, $match) ? $match[1] : '';
    }

    private function absoluteUrl(string $href): ?string
    {
        if (str_starts_with($href, '/')) {
            return 'https://www.google.com' . $href;
        }

        return str_starts_with($href, 'https://www.google.com/')
            ? $href
            : null;
    }

    private function xpath(string $html): DOMXPath
    {
        $previous = libxml_use_internal_errors(true);
        $document = new DOMDocument();
        $document->loadHTML('<?xml encoding="UTF-8">' . $html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return new DOMXPath($document);
    }

    private function cleanText(string $value): string
    {
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', strip_tags($value)) ?? '');
    }

    private function normalizeEmploymentType(mixed $type): ?string
    {
        if (is_array($type)) {
            $type = $type[0] ?? '';
        }

        return match (strtoupper(trim((string) $type))) {
            'FULL_TIME' => 'Tempo integral',
            'PART_TIME' => 'Meio período',
            'CONTRACT' => 'Contrato',
            'TEMPORARY' => 'Temporário',
            'INTERN' => 'Estágio',
            default => trim((string) $type) !== '' ? trim((string) $type) : null,
        };
    }
}
