<?php

namespace App\\Sources;

use App\\Contracts\\VacancySource;
use App\\Services\\VacancyLocationFilter;
use Carbon\\CarbonImmutable;
use Illuminate\\Support\\Facades\\Http;
use Illuminate\\Support\\Str;
use RuntimeException;

class PhenomSource implements VacancySource
{
    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly string $companyKey,
        private readonly string $companyName,
        private readonly string $careerUrl,
        private readonly string $country = 'br',
        private readonly string $language = 'pt',
        private readonly ?string $caBundle = null,
        private readonly int $maxJobs = 300,
        private readonly int $initialLookbackDays = 60,
        private readonly int $requestDelayMs = 150,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'phenom-' . $this->companyKey;
    }

    public function fetch(): iterable
    {
        $baseUrl = $this->baseUrl();
        $pageUrl = rtrim($this->careerUrl, '/') . '/' . $this->country . '/' . $this->language . '/search-results';
        $page = $this->request()->get($pageUrl);
        $page->throw();

        $refNum = $this->extractRefNum($page->body());
        if ($refNum === null) {
            throw new RuntimeException("Não foi possível identificar o refNum Phenom do portal {$this->companyName}.");
        }

        $from = 0;
        $size = 50;
        $seen = [];
        $vacancies = [];
        $totalHits = null;
        $cutoff = CarbonImmutable::now('UTC')->subDays($this->initialLookbackDays);
        $maxPages = max(1, (int) ceil($this->maxJobs / $size));

        for ($pageNumber = 0; $pageNumber < $maxPages && count($vacancies) < $this->maxJobs; $pageNumber++) {
            $response = $this->request()->post($baseUrl . '/widgets', [
                'lang' => $this->language . '_' . $this->country,
                'deviceType' => 'desktop',
                'country' => $this->country,
                'pageName' => 'search-results',
                'ddoKey' => 'refineSearch',
                'from' => $from,
                'size' => $size,
                'jobs' => true,
                'counts' => true,
                'siteType' => 'external',
                'keywords' => '',
                'global' => true,
                'selected_fields' => [],
                'sort' => ['order' => 'desc', 'field' => 'dateCreated'],
                'refNum' => $refNum,
            ]);
            $response->throw();

            $payload = $response->json('refineSearch');
            $jobs = data_get($payload, 'data.jobs');
            if (!is_array($payload) || !is_array($jobs)) {
                throw new RuntimeException("Resposta inesperada da busca Phenom para {$this->companyName}.");
            }

            $totalHits = (int) ($payload['totalHits'] ?? 0);
            if ($jobs === []) {
                break;
            }

            foreach ($jobs as $listing) {
                if (!is_array($listing)) {
                    continue;
                }
                $jobSeqNo = trim((string) ($listing['jobSeqNo'] ?? ''));
                if ($jobSeqNo === '' || isset($seen[$jobSeqNo])) {
                    continue;
                }
                $seen[$jobSeqNo] = true;

                $detailResponse = $this->request()->post($baseUrl . '/widgets', [
                    'lang' => $this->language . '_' . $this->country,
                    'deviceType' => 'desktop',
                    'country' => $this->country,
                    'pageName' => 'job',
                    'ddoKey' => 'jobDetail',
                    'jobSeqNo' => $jobSeqNo,
                    'siteType' => 'external',
                    'refNum' => $refNum,
                ]);
                $detailResponse->throw();
                $detail = data_get($detailResponse->json(), 'jobDetail.data.job', []);
                if (!is_array($detail) || $detail === []) {
                    continue;
                }

                $title = $this->cleanText($detail['title'] ?? $listing['title'] ?? '');
                if ($title === '' || !$this->isTechnologyRole($title)) {
                    continue;
                }

                $description = $this->cleanDescription($detail['description'] ?? $listing['description'] ?? '');
                $publishedAt = $this->parseDate(
                    $detail['postedDate'] ?? $detail['datePosted'] ?? $listing['postedDate'] ?? $listing['datePosted'] ?? null
                );
                if ($description === '' || $publishedAt === null || CarbonImmutable::parse($publishedAt)->lt($cutoff)) {
                    continue;
                }

                $location = $this->extractLocation($detail, $listing);
                if (!$this->isBrazilianLocation($location)) {
                    continue;
                }

                $workModel = $this->locationFilter->classifyWorkModel($title, $location, $description);
                if (!$this->locationFilter->isEligibleForCollection($location, $title, $description, $workModel)) {
                    continue;
                }

                $jobUrl = $this->jobUrl($detail, $listing, $jobSeqNo);
                $applicationUrl = $this->absoluteUrl($detail['applyUrl'] ?? $listing['applyUrl'] ?? null, $jobUrl);

                $vacancies[] = [
                    'title' => $title,
                    'company' => $this->companyName,
                    'description' => $description,
                    'location' => $location !== '' ? $location : null,
                    'work_model' => $workModel,
                    'employment_type' => $this->normalizeEmploymentType($detail['type'] ?? $detail['employmentType'] ?? null),
                    'salary' => null,
                    'application_url' => $applicationUrl ?? $jobUrl,
                    'external_id' => $this->name() . ':' . $jobSeqNo,
                    'original_published_at' => $publishedAt,
                    'source_category' => $this->cleanText($detail['category'] ?? $detail['department'] ?? '') ?: null,
                    'source_is_technology' => true,
                ];

                if (count($vacancies) >= $this->maxJobs) {
                    break;
                }

                if ($this->requestDelayMs > 0) {
                    usleep($this->requestDelayMs * 1000);
                }
            }

            $from += count($jobs);
            if ($from >= $totalHits || count($jobs) < $size) {
                break;
            }
        }

        return $vacancies;
    }

    private function request()
    {
        return Http::timeout(45)
            ->withOptions(['verify' => $this->caBundle ?: true])
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)',
                'Accept' => 'application/json, text/html',
                'Content-Type' => 'application/json',
            ]);
    }

    private function baseUrl(): string
    {
        $parts = parse_url($this->careerUrl);
        if (!is_array($parts) || ($parts['scheme'] ?? '') !== 'https' || empty($parts['host'])) {
            throw new RuntimeException('URL do portal Phenom inválida.');
        }

        return $parts['scheme'] . '://' . $parts['host'];
    }

    private function extractRefNum(string $html): ?string
    {
        if (preg_match('/["\\']refNum["\\']\\s*:\\s*["\\']([A-Za-z0-9_-]+)["\\']/i', $html, $matches)) {
            return $matches[1];
        }
        if (preg_match('~/CareerConnectResources/([A-Za-z0-9_-]+)/~i', $html, $matches)) {
            return $matches[1];
        }
        return null;
    }

    private function extractLocation(array $detail, array $listing): string
    {
        $locations = $detail['multi_location'] ?? $listing['multi_location'] ?? $detail['location'] ?? $listing['location'] ?? [];
        if (is_string($locations)) {
            return $this->cleanText($locations);
        }
        if (!is_array($locations)) {
            return '';
        }

        $values = [];
        foreach ($locations as $location) {
            if (is_array($location)) {
                $location = $location['name'] ?? $location['location'] ?? $location['value'] ?? '';
            }
            if (is_scalar($location) && trim((string) $location) !== '') {
                $values[] = $this->cleanText((string) $location);
            }
        }
        return implode('; ', array_unique($values));
    }

    private function isBrazilianLocation(string $location): bool
    {
        $normalized = Str::ascii(mb_strtolower($location));
        return $location !== '' && (bool) preg_match('/\\b(brasil|brazil)\\b|,\\s*br\\b/u', $normalized);
    }

    private function isTechnologyRole(string $title): bool
    {
        $normalized = Str::ascii(mb_strtolower($title));
        if (preg_match('/\\b(data|dados|analytics|business intelligence|\\bbi\\b|machine learning|artificial intelligence|inteligencia artificial|\\bai\\b|sap|abap|erp)\\b/u', $normalized)) {
            return false;
        }

        return (bool) preg_match('/\\b(software|developer|desenvolvedor|desenvolvimento|programador|programacao|engenheiro de software|software engineer|it support|suporte tecnico|service desk|help desk|infraestrutura|infrastructure|cloud|devops|cybersecurity|cyber security|seguranca da informacao|security engineer|network engineer|engenheiro de redes|systems analyst|analista de sistemas|it analyst|analista de ti|digital technology|tecnologia da informacao|qa engineer|quality assurance|test engineer|automation engineer)\\b/u', $normalized);
    }

    private function jobUrl(array $detail, array $listing, string $jobSeqNo): string
    {
        $url = $detail['url'] ?? $detail['jobUrl'] ?? $listing['url'] ?? $listing['jobUrl'] ?? null;
        if (is_string($url) && trim($url) !== '') {
            return $this->absoluteUrl($url, $this->careerUrl) ?? $this->careerUrl;
        }

        $jobId = $detail['jobId'] ?? $listing['jobId'] ?? $jobSeqNo;
        return rtrim($this->careerUrl, '/') . '/' . $this->country . '/' . $this->language . '/job/' . rawurlencode((string) $jobId);
    }

    private function absoluteUrl(mixed $url, string $fallback): ?string
    {
        if (!is_string($url) || trim($url) === '') {
            return $fallback;
        }
        if (str_starts_with($url, 'https://')) {
            return $url;
        }
        if (str_starts_with($url, '/')) {
            return $this->baseUrl() . $url;
        }
        return $fallback;
    }

    private function parseDate(mixed $value): ?string
    {
        if (!is_string($value) || trim($value) === '') {
            return null;
        }
        try {
            return CarbonImmutable::parse($value, 'UTC')->toIso8601String();
        } catch (\\Throwable) {
            return null;
        }
    }

    private function normalizeEmploymentType(mixed $value): ?string
    {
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

    private function cleanDescription(mixed $value): string
    {
        if (!is_string($value)) {
            return '';
        }
        $value = preg_replace('~<(script|style)\\b[^>]*>.*?</\\1>~is', ' ', $value) ?? $value;
        $value = preg_replace('~</(p|div|li|br|h[1-6])\\s*>~i', "\\n", $value) ?? $value;
        return $this->cleanText(strip_tags($value));
    }

    private function cleanText(mixed $value): string
    {
        if (!is_string($value)) {
            return '';
        }
        return trim(preg_replace('/\\s+/u', ' ', html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
    }
}
