<?php

namespace App\Sources;

use App\Contracts\VacancySource;
use App\Services\VacancyLocationFilter;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class RecruiteeSource implements VacancySource
{
    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly string $companyKey,
        private readonly string $companyName,
        private readonly string $baseUrl,
        private readonly ?string $caBundle = null,
        private readonly ?string $apiToken = null,
        private readonly int $maxJobs = 200,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'recruitee:' . $this->companyKey;
    }

    public function fetch(): iterable
    {
        $request = Http::acceptJson()
            ->timeout(30)
            ->withUserAgent('Mozilla/5.0 (compatible; TI-Vagas/1.0)')
            ->withOptions(['verify' => $this->caBundle ?: true]);

        if (is_string($this->apiToken) && trim($this->apiToken) !== '') {
            $request = $request->withHeaders([
                'X-Careers-Sites-Token' => trim($this->apiToken),
            ]);
        }

        $response = $request->get(rtrim($this->baseUrl, '/') . '/api/offers/');

        if ($response->status() === 401) {
            throw new RuntimeException(
                'Recruitee exige token de Careers Site API. Configure a variável de ambiente da empresa.'
            );
        }

        if (!$response->successful()) {
            throw new RuntimeException(
                'A API pública de ofertas do Recruitee respondeu HTTP ' . $response->status() . '.'
            );
        }

        $payload = $response->json();
        $offers = is_array($payload) ? ($payload['offers'] ?? null) : null;

        if (!is_array($offers)) {
            throw new RuntimeException('A API do Recruitee retornou uma lista de ofertas em formato inesperado.');
        }

        $vacancies = [];
        foreach ($offers as $offer) {
            if (!is_array($offer)) {
                continue;
            }

            $vacancy = $this->normalizeOffer($offer);
            if ($vacancy !== null) {
                $vacancies[] = $vacancy;
            }

            if (count($vacancies) >= max(1, $this->maxJobs)) {
                break;
            }
        }

        return $vacancies;
    }

    private function normalizeOffer(array $offer): ?array
    {
        $title = $this->cleanText($offer['title'] ?? null);
        $description = $this->cleanDescription(implode("\n\n", array_filter([
            $this->scalar($offer['description'] ?? null),
            $this->scalar($offer['requirements'] ?? null),
            $this->scalar($offer['responsibilities'] ?? null),
        ])));

        $publishedAt = $this->parsePublishedAt($offer['published_at'] ?? null);
        $id = $offer['id'] ?? null;

        if ($title === '' || $description === '' || $publishedAt === null || !is_scalar($id)) {
            return null;
        }

        $location = $this->extractLocation($offer);
        $workModel = $this->resolveWorkModel($offer, $title, $location, $description);

        if (!$this->locationFilter->isEligibleForCollection(
            $location,
            $title,
            $description,
            $workModel
        )) {
            return null;
        }

        $applicationUrl = $this->scalar(
            $offer['careers_url'] ?? $offer['url'] ?? null
        );

        if ($applicationUrl === '' && is_string($offer['slug'] ?? null) && trim($offer['slug']) !== '') {
            $applicationUrl = rtrim($this->baseUrl, '/') . '/o/' . ltrim(trim($offer['slug']), '/');
        }

        if (!filter_var($applicationUrl, FILTER_VALIDATE_URL)) {
            return null;
        }

        return [
            'title' => $title,
            'company' => $this->companyName,
            'description' => $description,
            'location' => $location !== '' ? $location : null,
            'work_model' => $workModel,
            'employment_type' => $this->normalizeEmploymentType(
                $offer['employment_type_code'] ?? $offer['employment_type'] ?? null
            ),
            'salary' => null,
            'application_url' => $applicationUrl,
            'external_id' => (string) $id,
            'original_published_at' => $publishedAt->toIso8601String(),
        ];
    }

    private function extractLocation(array $offer): string
    {
        $locations = [];
        $primary = $offer['location'] ?? null;

        if (is_string($primary) && trim($primary) !== '') {
            $locations[] = trim($primary);
        } elseif (is_array($primary)) {
            $locations[] = $this->formatLocation($primary);
        }

        foreach (($offer['locations'] ?? []) as $location) {
            if (is_array($location)) {
                $formatted = $this->formatLocation($location);
                if ($formatted !== '') {
                    $locations[] = $formatted;
                }
            }
        }

        foreach (['city', 'state', 'country'] as $field) {
            $value = $this->scalar($offer[$field] ?? null);
            if ($value !== '' && !in_array($value, $locations, true)) {
                $locations[] = $value;
            }
        }

        return implode('; ', array_values(array_unique(array_filter($locations))));
    }

    private function formatLocation(array $location): string
    {
        return implode(', ', array_filter(array_map(
            fn (string $field): string => $this->scalar($location[$field] ?? null),
            ['name', 'city', 'state', 'country']
        )));
    }

    private function resolveWorkModel(
        array $offer,
        string $title,
        string $location,
        string $description
    ): ?string {
        if (($offer['hybrid'] ?? false) === true) {
            return 'Híbrido';
        }

        if (($offer['remote'] ?? false) === true) {
            return 'Remoto';
        }

        if (($offer['on_site'] ?? false) === true) {
            return 'Presencial';
        }

        return $this->locationFilter->classifyWorkModel($title, $location, $description);
    }

    private function normalizeEmploymentType(mixed $value): ?string
    {
        $value = strtolower(trim($this->scalar($value)));

        return match ($value) {
            'fulltime', 'full_time', 'full-time' => 'Tempo integral',
            'parttime', 'part_time', 'part-time' => 'Meio período',
            'internship', 'intern' => 'Estágio',
            'contract', 'contractor' => 'Contrato',
            'temporary', 'temp' => 'Temporário',
            default => null,
        };
    }

    private function parsePublishedAt(mixed $value): ?CarbonImmutable
    {
        if (!is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return CarbonImmutable::parse($value);
        } catch (Throwable) {
            return null;
        }
    }

    private function cleanDescription(string $value): string
    {
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = preg_replace('/<\s*br\s*\/?\s*>/i', "\n", $value) ?? $value;
        $value = preg_replace('/<\/(?:p|div|li|h[1-6])\s*>/i', "\n", $value) ?? $value;
        $value = strip_tags($value);
        $value = preg_replace('/[ \t]+/u', ' ', $value) ?? $value;
        $value = preg_replace('/\n{3,}/u', "\n\n", $value) ?? $value;

        return trim($value);
    }

    private function cleanText(mixed $value): string
    {
        return trim(html_entity_decode(strip_tags($this->scalar($value)), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    private function scalar(mixed $value): string
    {
        if (!is_string($value) && !is_numeric($value)) {
            return '';
        }

        return trim((string) $value);
    }
}
