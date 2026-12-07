<?php

namespace App\Sources;

use App\Contracts\VacancySource;
use App\Services\VacancyLocationFilter;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class RipplingGlobalSource implements VacancySource
{
    private const API_BASE = 'https://api.rippling.com/platform/api/ats';

    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly array $companies,
        private readonly ?string $caBundle = null,
        private readonly int $maxJobs = 3000,
        private readonly int $maxJobsPerTenant = 200,
        private readonly int $pageSize = 100,
        private readonly int $requestDelayMs = 150,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'rippling-global';
    }

    public function fetch(): iterable
    {
        $vacancies = [];

        foreach ($this->companies as $tenant => $company) {
            if (count($vacancies) >= $this->maxJobs) {
                break;
            }

            $slug = trim((string) ($company['slug'] ?? $tenant));
            $companyName = trim((string) ($company['name'] ?? $tenant));

            if (!preg_match('/^[A-Za-z0-9][A-Za-z0-9-]{0,62}$/', $slug)) {
                Log::warning('Rippling: identificador de tenant inválido.', [
                    'tenant' => $tenant,
                    'slug' => $slug,
                ]);
                continue;
            }

            try {
                $items = $this->listJobs($slug, $this->maxJobsPerTenant);
                $seen = [];
                $processedCount = 0;

                foreach ($items as $item) {
                    if (
                        count($vacancies) >= $this->maxJobs
                        || $processedCount >= $this->maxJobsPerTenant
                    ) {
                        break;
                    }

                    if (!is_array($item)) {
                        continue;
                    }

                    $id = trim((string) ($item['id'] ?? $item['uuid'] ?? ''));
                    if ($id === '' || isset($seen[$id])) {
                        continue;
                    }
                    $seen[$id] = true;
                    $processedCount++;

                    try {
                        $detail = $this->fetchJobDetail($slug, $id);
                        if ($detail === null) {
                            continue;
                        }

                        $vacancy = $this->normalizeJob(
                            $item,
                            $detail,
                            $slug,
                            $companyName,
                            $id
                        );

                        if ($vacancy !== null) {
                            $vacancies[] = $vacancy;
                        }
                    } catch (Throwable $exception) {
                        Log::warning('Rippling: falha isolada ao consultar vaga.', [
                            'tenant' => $slug,
                            'job_id' => $id,
                            'error' => $exception->getMessage(),
                        ]);
                    }

                    $this->delay();
                }
            } catch (Throwable $exception) {
                Log::warning('Rippling: falha isolada ao consultar tenant.', [
                    'tenant' => $slug,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return $vacancies;
    }

    private function listJobs(string $slug, int $maxItems): array
    {
        $items = [];
        $pageSize = min(1000, max(1, $this->pageSize));

        for ($page = 0; $page < 100; $page++) {
            $response = $this->http()->get(
                self::API_BASE . '/v2/board/' . rawurlencode($slug) . '/jobs',
                [
                    'page' => $page,
                    'pageSize' => $pageSize,
                    'groupJobsByLocation' => 'true',
                ]
            );

            $response->throw();
            $payload = $response->json();

            if (!is_array($payload) || !is_array($payload['items'] ?? null)) {
                throw new RuntimeException('Resposta inválida da listagem pública da Rippling.');
            }

            foreach ($payload['items'] as $item) {
                if (is_array($item)) {
                    $items[] = $item;
                    if (count($items) >= $maxItems) {
                        break 2;
                    }
                }
            }

            $totalPages = (int) ($payload['totalPages'] ?? 0);
            if ($totalPages > 0 && $page + 1 >= $totalPages) {
                break;
            }

            if ($payload['items'] === [] || ($totalPages === 0 && count($payload['items']) < $pageSize)) {
                break;
            }

            $this->delay();
        }

        return $items;
    }

    private function fetchJobDetail(string $slug, string $id): ?array
    {
        $response = $this->http()->get(
            self::API_BASE . '/v1/board/' . rawurlencode($slug) . '/jobs/' . rawurlencode($id)
        );

        if (in_array($response->status(), [404, 410], true)) {
            return null;
        }

        $response->throw();
        $payload = $response->json();

        if (!is_array($payload)) {
            return null;
        }

        if (is_array($payload['job'] ?? null)) {
            $payload = $payload['job'];
        }

        return $payload;
    }

    private function normalizeJob(
        array $item,
        array $detail,
        string $slug,
        string $companyName,
        string $id
    ): ?array {
        $title = trim((string) ($detail['name'] ?? $item['name'] ?? ''));
        $publishedAt = $this->normalizeDate($detail['createdOn'] ?? null);
        $description = $this->normalizeDescription($detail['description'] ?? null);

        if ($title === '' || $publishedAt === null || $description === '') {
            return null;
        }

        $locations = $this->extractBrazilianLocations(
            $detail['workLocations'] ?? $item['locations'] ?? []
        );

        if ($locations === []) {
            return null;
        }

        $location = implode(' / ', array_values(array_unique(array_filter(array_column($locations, 'label')))));
        $workplaceTypes = array_values(array_unique(array_filter(array_column($locations, 'workplace_type'))));
        $workModel = $this->normalizeWorkModel($workplaceTypes)
            ?? $this->locationFilter->classifyWorkModel($title, $location, $description);

        if (!$this->locationFilter->isEligibleForCollection(
            $location,
            $title,
            $description,
            $workModel
        )) {
            return null;
        }

        $employmentType = $this->normalizeEmploymentType($detail['employmentType'] ?? null);
        $salary = $this->normalizeSalary($detail['payRangeDetails'] ?? []);

        $url = trim((string) ($item['url'] ?? ''));
        if ($url === '' || parse_url($url, PHP_URL_HOST) !== 'ats.rippling.com') {
            $url = 'https://ats.rippling.com/' . rawurlencode($slug) . '/jobs/' . rawurlencode($id);
        }

        return [
            'title' => $title,
            'company' => $companyName,
            'description' => $description,
            'location' => $location !== '' ? $location : null,
            'work_model' => $workModel,
            'employment_type' => $employmentType,
            'salary' => $salary,
            'application_url' => $url,
            'external_id' => $slug . ':' . $id,
            'original_published_at' => $publishedAt,
        ];
    }

    private function extractBrazilianLocations(mixed $rawLocations): array
    {
        if (!is_array($rawLocations)) {
            return [];
        }

        $locations = [];
        foreach ($rawLocations as $raw) {
            if (!is_array($raw)) {
                continue;
            }

            $country = $this->value($raw, ['country', 'countryName', 'country_name']);
            $countryCode = strtoupper($this->value($raw, ['countryCode', 'country_code', 'countryIsoCode']));
            if (
                $countryCode !== 'BR'
                && !in_array(Str::ascii(Str::lower($country)), ['brazil', 'brasil'], true)
            ) {
                continue;
            }

            $city = $this->value($raw, ['city', 'cityName']);
            $state = $this->value($raw, ['state', 'stateName', 'region']);
            $label = $this->value($raw, ['name', 'label', 'location']);
            if ($label === '') {
                $label = implode(', ', array_filter([$city, $state, 'Brasil']));
            }

            $workplaceType = strtoupper($this->value($raw, ['workplaceType', 'workplace_type', 'type']));
            $locations[] = [
                'label' => $label,
                'workplace_type' => $workplaceType,
            ];
        }

        return $locations;
    }

    private function normalizeDescription(mixed $description): string
    {
        if (is_string($description)) {
            return $this->cleanHtml($description);
        }

        if (!is_array($description)) {
            return '';
        }

        $parts = [];
        foreach (['company', 'role'] as $section) {
            $value = $description[$section] ?? null;
            if (is_string($value) && trim($value) !== '') {
                $text = $this->cleanHtml($value);
                if ($text !== '') {
                    $parts[] = $text;
                }
            }
        }

        if ($parts === []) {
            foreach ($description as $value) {
                if (is_string($value) && trim($value) !== '') {
                    $text = $this->cleanHtml($value);
                    if ($text !== '') {
                        $parts[] = $text;
                    }
                }
            }
        }

        return trim(implode("\n\n", array_unique($parts)));
    }

    private function cleanHtml(string $html): string
    {
        $html = preg_replace('/<\s*br\s*\/?\s*>|<\/\s*(p|div|li|h[1-6])\s*>/i', "\n", $html);
        $html = preg_replace('/<\s*li\b[^>]*>/i', "\n- ", $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\n{3,}/', "\n\n", preg_replace('/[ \t]+/', ' ', $text)));
    }

    private function normalizeWorkModel(array $types): ?string
    {
        if (
            in_array('HYBRID', $types, true)
            || (in_array('REMOTE', $types, true) && in_array('ON_SITE', $types, true))
        ) {
            return 'Híbrido';
        }
        if (in_array('REMOTE', $types, true)) {
            return 'Remoto';
        }
        if (in_array('ON_SITE', $types, true)) {
            return 'Presencial';
        }

        return null;
    }

    private function normalizeEmploymentType(mixed $type): ?string
    {
        if (is_array($type)) {
            $type = $type['id'] ?? $type['label'] ?? $type['name'] ?? '';
        }

        $value = trim((string) $type);
        if ($value === '') {
            return null;
        }

        return match (Str::lower($value)) {
            'full_time', 'full-time', 'fulltime' => 'Tempo integral',
            'part_time', 'part-time', 'parttime' => 'Meio período',
            'contract', 'contractor' => 'Contrato',
            'intern', 'internship' => 'Estágio',
            'temporary' => 'Temporário',
            default => Str::headline(str_replace(['_', '-'], ' ', $value)),
        };
    }

    private function normalizeSalary(mixed $ranges): ?string
    {
        if (!is_array($ranges) || $ranges === []) {
            return null;
        }

        $formatted = [];
        foreach ($ranges as $range) {
            if (!is_array($range)) {
                continue;
            }

            $currency = trim((string) ($range['currency'] ?? ''));
            $minimum = $range['rangeStart'] ?? null;
            $maximum = $range['rangeEnd'] ?? null;
            $frequency = trim((string) ($range['frequency'] ?? ''));
            if ($minimum === null && $maximum === null) {
                continue;
            }

            $amount = $currency !== '' ? $currency . ' ' : '';
            if ($minimum !== null && $maximum !== null) {
                $amount .= $minimum . ' - ' . $maximum;
            } else {
                $amount .= $minimum ?? $maximum;
            }
            if ($frequency !== '') {
                $amount .= ' / ' . $frequency;
            }
            $formatted[] = $amount;
        }

        return $formatted !== [] ? implode('; ', array_unique($formatted)) : null;
    }

    private function value(array $data, array $keys): string
    {
        foreach ($keys as $key) {
            $value = $data[$key] ?? null;
            if (is_string($value) || is_numeric($value)) {
                return trim((string) $value);
            }
            if (is_array($value)) {
                foreach (['name', 'label', 'code', 'value'] as $nested) {
                    if (isset($value[$nested]) && (is_string($value[$nested]) || is_numeric($value[$nested]))) {
                        return trim((string) $value[$nested]);
                    }
                }
            }
        }

        return '';
    }

    private function normalizeDate(mixed $date): ?string
    {
        if (!is_string($date) || trim($date) === '') {
            return null;
        }

        try {
            return CarbonImmutable::parse($date, 'UTC')->toIso8601String();
        } catch (Throwable) {
            return null;
        }
    }

    private function http()
    {
        return Http::timeout(45)
            ->withOptions(['verify' => $this->caBundle ?: true])
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)',
                'Accept' => 'application/json',
            ]);
    }

    private function delay(): void
    {
        if ($this->requestDelayMs > 0) {
            usleep($this->requestDelayMs * 1000);
        }
    }
}
