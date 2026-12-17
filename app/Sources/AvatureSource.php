<?php

namespace App\Sources;

use App\Contracts\VacancySource;
use App\Services\VacancyLocationFilter;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class AvatureSource implements VacancySource
{
    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly string $companyKey,
        private readonly string $companyName,
        private readonly string $baseUrl,
        private readonly string $portal,
        private readonly ?string $caBundle = null,
        private readonly int $maxPages = 50,
        private readonly int $maxJobs = 300,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'avature:' . $this->companyKey;
    }

    public function fetch(): iterable
    {
        $client = Http::timeout(45)
            ->withOptions(['verify' => $this->caBundle ?: true])
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)',
                'Accept' => 'text/html,application/xhtml+xml',
            ]);

        $vacancies = [];
        $seenIds = [];
        $seenPages = [];

        for ($page = 0; $page < $this->maxPages; $page++) {
            $listingUrl = rtrim($this->baseUrl, '/') . '/'
                . trim($this->portal, '/') . '/SearchJobs/';

            $response = $client->get($listingUrl, [
                'jobOffset' => $page * 6,
            ]);
            $response->throw();

            $jobs = $this->extractJobLinks($response->body());
            if ($jobs === []) {
                break;
            }

            $signature = hash('sha256', implode('|', array_column($jobs, 'id')));
            if (isset($seenPages[$signature])) {
                break;
            }
            $seenPages[$signature] = true;

            foreach ($jobs as $job) {
                if (isset($seenIds[$job['id']])) {
                    continue;
                }
                $seenIds[$job['id']] = true;

                try {
                    $vacancy = $this->fetchJobDetails($client, $job);
                    if ($vacancy !== null) {
                        $vacancies[] = $vacancy;
                    }
                } catch (Throwable $exception) {
                    Log::warning('Falha ao consultar vaga Avature.', [
                        'company' => $this->companyName,
                        'job_id' => $job['id'],
                        'url' => $job['url'],
                        'error' => $exception->getMessage(),
                    ]);
                }

                if (count($vacancies) >= $this->maxJobs) {
                    return $vacancies;
                }
            }
        }

        return $vacancies;
    }

    private function extractJobLinks(string $html): array
    {
        $previousState = libxml_use_internal_errors(true);

        try {
            $document = new \DOMDocument('1.0', 'UTF-8');
            $document->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR);
            $xpath = new \DOMXPath($document);
            $nodes = $xpath->query('//a[@href]');
            if ($nodes === false) {
                return [];
            }

            $jobs = [];
            foreach ($nodes as $node) {
                $href = trim($node->attributes?->getNamedItem('href')?->nodeValue ?? '');
                if (!preg_match('~/JobDetail/([^/?#]+)~i', $href, $matches)) {
                    continue;
                }

                $id = trim($matches[1]);
                $title = $this->cleanText($node->textContent);
                if ($title === '') {
                    $title = $this->cleanText($node->attributes?->getNamedItem('title')?->nodeValue ?? '');
                }
                if ($id === '' || $title === '') {
                    continue;
                }

                $jobs[$id] = [
                    'id' => $id,
                    'title' => $title,
                    'url' => $this->resolveUrl($href),
                ];
            }

            return array_values($jobs);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousState);
        }
    }

    private function fetchJobDetails($client, array $job): ?array
    {
        $response = $client->get($job['url']);
        $response->throw();
        $html = $response->body();
        if (trim($html) === '') {
            return null;
        }

        $posting = $this->extractJobPosting($html);
        $title = $this->cleanText($posting['title'] ?? $job['title']);
        $description = $this->cleanDescription($posting['description'] ?? $this->extractDescription($html));
        $publishedAt = $this->normalizeDate($posting['datePosted'] ?? $this->extractPublishedDate($html));
        $location = $this->extractLocation($posting['jobLocation'] ?? null);
        $employmentType = $this->cleanText($posting['employmentType'] ?? '');
        $workModel = $this->locationFilter->classifyWorkModel($title, $location, $description);

        if ($title === '' || $description === '' || $publishedAt === null) {
            return null;
        }

        if (!$this->locationFilter->isEligibleForCollection($location, $title, $description, $workModel)) {
            return null;
        }

        return [
            'title' => $title,
            'company' => $this->companyName,
            'description' => $description,
            'location' => $location !== '' ? $location : null,
            'work_model' => $workModel,
            'employment_type' => $this->normalizeEmployment($employmentType),
            'salary' => null,
            'application_url' => $job['url'],
            'external_id' => $this->name() . ':' . $job['id'],
            'original_published_at' => $publishedAt,
        ];
    }

    private function extractJobPosting(string $html): array
    {
        $previousState = libxml_use_internal_errors(true);

        try {
            $document = new \DOMDocument('1.0', 'UTF-8');
            $document->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR);
            $xpath = new \DOMXPath($document);
            $nodes = $xpath->query('//script[@type="application/ld+json"]');
            if ($nodes === false) {
                return [];
            }

            foreach ($nodes as $node) {
                $data = json_decode($node->textContent, true);
                foreach ($this->flattenJsonLd($data) as $item) {
                    $type = $item['@type'] ?? null;
                    if ($type === 'JobPosting' || (is_array($type) && in_array('JobPosting', $type, true))) {
                        return $item;
                    }
                }
            }

            return [];
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousState);
        }
    }

    private function flattenJsonLd(mixed $data): array
    {
        if (!is_array($data)) {
            return [];
        }

        if (isset($data['@graph']) && is_array($data['@graph'])) {
            return $data['@graph'];
        }

        return array_is_list($data) ? $data : [$data];
    }

    private function extractDescription(string $html): string
    {
        $previousState = libxml_use_internal_errors(true);

        try {
            $document = new \DOMDocument('1.0', 'UTF-8');
            $document->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR);
            $xpath = new \DOMXPath($document);
            $nodes = $xpath->query('//main//p | //main//li | //article//p | //article//li');
            if ($nodes === false || $nodes->length === 0) {
                $nodes = $xpath->query('//p | //li');
            }
            $parts = [];
            if ($nodes !== false) {
                foreach ($nodes as $node) {
                    $text = $this->cleanText($node->textContent);
                    if ($text !== '' && !in_array($text, $parts, true)) {
                        $parts[] = $text;
                    }
                }
            }

            return implode("\n", $parts);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousState);
        }
    }

    private function extractPublishedDate(string $html): ?string
    {
        $text = $this->cleanText(strip_tags($html));
        if (preg_match('/(?:date posted|posted on|publicada em|data de publica[cç][aã]o)[:\s]+(\d{4}-\d{2}-\d{2}|\d{1,2}[\/.-]\d{1,2}[\/.-]\d{4})/iu', $text, $matches)) {
            return $matches[1];
        }

        return null;
    }

    private function extractLocation(mixed $value): string
    {
        if (!is_array($value)) {
            return '';
        }

        if (array_is_list($value)) {
            $parts = [];
            foreach ($value as $item) {
                $location = $this->extractLocation($item);
                if ($location !== '') {
                    $parts[] = $location;
                }
            }
            return implode(' / ', array_unique($parts));
        }

        $address = $value['address'] ?? $value;
        if (!is_array($address)) {
            return $this->cleanText($address);
        }

        return implode(', ', array_filter([
            $this->cleanText($address['addressLocality'] ?? ''),
            $this->cleanText($address['addressRegion']['name'] ?? $address['addressRegion'] ?? ''),
            $this->cleanText($address['addressCountry']['name'] ?? $address['addressCountry'] ?? ''),
        ]));
    }

    private function resolveUrl(string $href): string
    {
        if (str_starts_with($href, 'https://') || str_starts_with($href, 'http://')) {
            $candidate = $href;
        } else {
            $candidate = rtrim($this->baseUrl, '/') . '/' . ltrim($href, '/');
        }

        $expectedHost = parse_url($this->baseUrl, PHP_URL_HOST);
        $actualHost = parse_url($candidate, PHP_URL_HOST);
        if (!$expectedHost || $actualHost !== $expectedHost) {
            throw new RuntimeException('A vaga Avature retornou um domínio externo inesperado.');
        }

        return $candidate;
    }

    private function normalizeDate(mixed $value): ?string
    {
        if (!is_string($value) && !is_numeric($value)) {
            return null;
        }

        try {
            return is_numeric($value)
                ? CarbonImmutable::createFromTimestamp((int) $value, 'UTC')->toIso8601String()
                : CarbonImmutable::parse((string) $value, 'UTC')->toIso8601String();
        } catch (Throwable) {
            return null;
        }
    }

    private function normalizeEmployment(string $value): ?string
    {
        $normalized = Str::ascii(mb_strtolower($value));
        return match (true) {
            str_contains($normalized, 'full') || str_contains($normalized, 'integral') => 'Tempo integral',
            str_contains($normalized, 'part') => 'Meio período',
            str_contains($normalized, 'contract') || str_contains($normalized, 'tempor') => 'Contrato',
            default => $value !== '' ? $value : null,
        };
    }

    private function cleanDescription(mixed $value): string
    {
        if (!is_string($value)) {
            return '';
        }

        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = preg_replace('/<\s*br\s*\/?\s*>|<\/\s*(p|div|h[1-6])\s*>/i', "\n", $value);
        $value = preg_replace('/<\s*li\b[^>]*>/i', "\n- ", $value);
        $value = strip_tags($value);

        return trim(preg_replace('/[ \t]+/u', ' ', $value) ?? '');
    }

    private function cleanText(mixed $value): string
    {
        if (!is_scalar($value)) {
            return '';
        }

        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
    }
}
