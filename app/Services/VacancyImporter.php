<?php

namespace App\Services;

use App\Contracts\VacancySource;
use App\Models\Vacancy;
use App\Models\VacancyAvailabilityCheck;
use App\Services\Geo\VacancyLocationResolver;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Throwable;

class VacancyImporter
{
    /** @var callable|null Recebe (motivo, dados) a cada descarte. */
    private $onSkip = null;

    public function __construct(
        private readonly VacancyAvailabilityDetector $availabilityDetector,
        private readonly GeoLocationNormalizer $geoLocationNormalizer,
        private readonly VacancyLocationResolver $locationResolver,
        private readonly VacancyEditorialFilter $editorialFilter,
        private readonly VacancyDuplicateDetector $duplicateDetector
    ) {
    }

    public function import(VacancySource $source): array
    {
        return $this->importFetched(
            $source->name(),
            $source->fetch()
        );
    }

    public function importFetched(
        string $sourceName,
        iterable $vacancies,
        ?callable $onSkip = null
    ): array {
        $this->onSkip = $onSkip;

        $sourceName = trim($sourceName);

        if ($sourceName === '') {
            throw new InvalidArgumentException(
                'A fonte precisa possuir um identificador.'
            );
        }

        $result = [
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
        ];

        foreach ($vacancies as $data) {
            if (!is_array($data)) {
                $this->skip($result, $sourceName, [], 'invalid_payload');
                continue;
            }

            $externalId = $data['external_id'] ?? null;

            if (
                !is_string($externalId) ||
                trim($externalId) === ''
            ) {
                $this->skip($result, $sourceName, $data, 'missing_external_id');
                continue;
            }

            $externalId = trim($externalId);

            $status = $data['status']
                ?? $data['job_status']
                ?? $data['availability_status']
                ?? null;

            if ($this->availabilityDetector->isUnavailable(
                is_string($data['title'] ?? null)
                    ? $data['title']
                    : null,
                is_string($data['description'] ?? null)
                    ? $data['description']
                    : null,
                is_string($status) ? $status : null
            )) {
                $existingVacancy = Vacancy::query()
                    ->when(
                        $sourceName === 'gupy-global',
                        // Inclui registros dos antigos coletores Gupy por empresa.
                        fn ($query) => $query->where('source', 'like', 'gupy-%'),
                        fn ($query) => $query->where('source', $sourceName)
                    )
                    ->where('external_id', $externalId)
                    ->first();

                if ($existingVacancy !== null) {
                    $checkedAt = now();

                    $existingVacancy->forceFill([
                        'availability_status' => 'expired',
                        'availability_checked_at' => $checkedAt,
                        'availability_http_status' => null,
                        'availability_consecutive_not_found' => 0,
                        'availability_last_error' => null,
                    ])->save();

                    VacancyAvailabilityCheck::query()->create([
                        'vacancy_id' => $existingVacancy->getKey(),
                        'check_type' => 'source',
                        'status' => 'expired',
                        'http_status' => null,
                        'checked_url' => $existingVacancy->application_url,
                        'final_url' => null,
                        'reason' => 'A fonte informou que a oportunidade está indisponível.',
                        'response_time_ms' => null,
                        'checked_at' => $checkedAt,
                    ]);
                }

                $this->skip($result, $sourceName, $data, 'source_reports_unavailable');

                continue;
            }

            $requiredFields = ['title', 'company', 'description'];

            $valid = true;

            foreach ($requiredFields as $field) {
                if (
                    !isset($data[$field]) ||
                    !is_string($data[$field]) ||
                    trim($data[$field]) === ''
                ) {
                    $valid = false;
                    break;
                }
            }

            $existingVacancy = Vacancy::query()
                ->where('source', $sourceName)
                ->where('external_id', $externalId)
                ->first();

            $legacyVacancy = null;
            if ($sourceName === 'gupy-global') {
                $legacyVacancy = Vacancy::query()
                    ->where('source', 'like', 'gupy-%')
                    ->where('external_id', $externalId)
                    ->orderBy('id')
                    ->first();
            }

            $storedVacancy = $legacyVacancy ?? $existingVacancy;
            $publicationDate = $storedVacancy?->original_published_at;
            $sourcePublicationDate = $data['original_published_at'] ?? null;

            // Uma republicação pode reutilizar o mesmo external_id. Nesse caso,
            // aceita a data mais recente informada pela fonte; datas antigas ou
            // inválidas nunca retrocedem/substituem a data já armazenada.
            if ($sourcePublicationDate !== null) {
                try {
                    $sourcePublishedAt = Carbon::parse($sourcePublicationDate);

                    if (
                        $publicationDate === null
                        || $sourcePublishedAt->gt(Carbon::parse($publicationDate))
                    ) {
                        $publicationDate = $sourcePublishedAt;
                    }
                } catch (Throwable) {
                    if ($publicationDate === null) {
                        $publicationDate = $sourcePublicationDate;
                    }
                }
            }

            $applicationUrl = is_string($data['application_url'] ?? null) && trim($data['application_url']) !== '' ? trim($data['application_url']) : null;
            $applicationEmail = is_string($data['application_email'] ?? null) && trim($data['application_email']) !== '' ? strtolower(trim($data['application_email'])) : null;
            $sourceUrl = is_string($data['source_url'] ?? null) && trim($data['source_url']) !== '' ? trim($data['source_url']) : ($applicationUrl !== null && $this->isValidHttpUrl($applicationUrl) ? $applicationUrl : null);
            $validApplicationUrl = $applicationUrl === null || $this->isValidApplicationUrl($applicationUrl);
            $validApplicationEmail = $applicationEmail === null || filter_var($applicationEmail, FILTER_VALIDATE_EMAIL) !== false;
            $hasApplicationChannel = $applicationUrl !== null;
            $validSourceUrl = $sourceUrl === null || $this->isValidHttpUrl($sourceUrl);

            if (!$valid || !$validApplicationUrl || !$validApplicationEmail || !$hasApplicationChannel || !$validSourceUrl || ($applicationUrl === null && $sourceUrl === null) || empty($publicationDate)) {
                $reason = !$valid ? 'missing_required_field' : (!$validApplicationUrl ? 'invalid_application_url' : (!$validApplicationEmail ? 'invalid_application_email' : (!$hasApplicationChannel ? 'missing_application_channel' : (!$validSourceUrl ? 'invalid_source_url' : 'missing_original_published_at'))));
                $this->skip($result, $sourceName, $data, $reason);
                continue;
            }

            try {
                $publishedAt = Carbon::parse(
                    $publicationDate
                );
            } catch (Throwable) {
                $this->skip($result, $sourceName, $data, 'invalid_original_published_at');
                continue;
            }

            if ($publishedAt->isFuture()) {
                $this->skip($result, $sourceName, $data, 'future_original_published_at');
                continue;
            }

            if ($publishedAt->lt(now()->subDays(60)->startOfDay())) {
                $this->skip($result, $sourceName, $data, 'publication_older_than_60_days');
                continue;
            }

            // LinkedIn Jobs também passa pelos filtros editoriais e geográficos
            // centrais. A coleta pública altera apenas a descoberta dos cartões;
            // não amplia os critérios de elegibilidade do TI Vagas.
            $editorialReason = $this->editorialFilter->rejectionReason($data, $sourceName);
            if ($editorialReason !== null) {
                $this->skip($result, $sourceName, $data, 'editorial_filter:' . $editorialReason);
                continue;
            }

            // Reaproveita registros existentes, inclusive os criados pelos antigos
            // coletores Gupy por empresa, sem substituir a data original de publicação.
            $vacancy = $storedVacancy ?? Vacancy::firstOrNew([
                'source' => $sourceName,
                'external_id' => $externalId,
            ]);

            $isNew = !$vacancy->exists;

            // Mantém a identidade da fonte original e evita cadastrar a mesma
            // candidatura novamente quando ela aparece em outra plataforma.
            if ($isNew) {
                $duplicate = $this->duplicateDetector->findDuplicate(
                    $data,
                    $sourceName,
                    $externalId
                );

                if ($duplicate !== null) {
                    $this->skip($result, $sourceName, $data, 'duplicate_in_another_source');
                    continue;
                }
            }

            $geo = $this->geoLocationNormalizer->normalize($data);

            // Identifica o município pela base do IBGE quando a fonte
            // não informa o código.
            $municipality = $geo['ibge_municipality_code'] === null
                ? $this->locationResolver->resolve(
                    is_string($data['location'] ?? null)
                        ? $data['location']
                        : null,
                    $data['title'],
                    $geo['city'],
                    $geo['state_code']
                )
                : null;

            // Nas fontes Gupy, um campo ausente numa nova coleta não apaga o valor já salvo.
            $previous = !$isNew && str_starts_with($sourceName, 'gupy-')
                ? $vacancy->only([
                    'location', 'work_model', 'employment_type', 'salary',
                    'source_category', 'is_technology', 'application_email',
                    'application_subject',
                ])
                : [];

            $vacancy->fill([
                'title' => trim($data['title']),
                'company' => trim($data['company']),
                'description' => trim($data['description']),
                'location' => $data['location'] ?? null,
                'work_model' => $data['work_model'] ?? null,
                'employment_type' => $data['employment_type'] ?? null,
                'salary' => $data['salary'] ?? null,
                'source_category' => is_string($data['source_category'] ?? null) ? $data['source_category'] : null,
                'is_technology' => is_bool($data['source_is_technology'] ?? null) ? $data['source_is_technology'] : null,
                'application_url' => $applicationUrl,
                'application_email' => $applicationEmail,
                'application_subject' => is_string($data['application_subject'] ?? null) ? (trim($data['application_subject']) ?: null) : null,
                'source_url' => $sourceUrl,
                'source' => $legacyVacancy !== null
                    ? $legacyVacancy->source
                    : $sourceName,
                'external_id' => $externalId,
                'collected_at' => now(),

                'city' => $municipality['name']
                    ?? $geo['city']
                    ?? $vacancy->city,
                'state' => $geo['state'] ?? $vacancy->state,
                'state_code' => $municipality['uf']
                    ?? $geo['state_code']
                    ?? $vacancy->state_code,
                'country_code' => $geo['country_code']
                    ?? ($municipality !== null ? 'BR' : $vacancy->country_code),
                'ibge_municipality_code' => $geo['ibge_municipality_code']
                    ?? $municipality['ibge']
                    ?? $vacancy->ibge_municipality_code,
                'latitude' => $geo['latitude'] ?? $vacancy->latitude,
                'longitude' => $geo['longitude'] ?? $vacancy->longitude,
            ]);

            foreach ($previous as $field => $value) {
                if ($vacancy->getAttribute($field) === null && $value !== null) {
                    $vacancy->setAttribute($field, $value);
                }
            }

            if (
                $isNew
                || $vacancy->original_published_at === null
                || $publishedAt->gt($vacancy->original_published_at)
            ) {
                $vacancy->original_published_at = $publishedAt;
            }

            // Uma vaga que reaparece em uma coleta válida da fonte voltou a ser
            // oferecida. Reativa somente depois de passar pelos filtros, data e
            // validações de candidatura acima.
            $reactivated = !$isNew && $vacancy->availability_status === 'expired';

            if ($reactivated) {
                $checkedAt = now();

                $vacancy->forceFill([
                    'availability_status' => 'active',
                    'availability_checked_at' => $checkedAt,
                    'availability_http_status' => null,
                    'availability_consecutive_not_found' => 0,
                    'availability_last_error' => null,
                ]);
            }

            $vacancy->save();

            if ($reactivated) {
                VacancyAvailabilityCheck::query()->create([
                    'vacancy_id' => $vacancy->getKey(),
                    'check_type' => 'source',
                    'status' => 'active',
                    'http_status' => null,
                    'checked_url' => $vacancy->application_url,
                    'final_url' => null,
                    'reason' => 'A oportunidade reapareceu em uma coleta válida da fonte.',
                    'response_time_ms' => null,
                    'checked_at' => $checkedAt,
                ]);
            }

            if ($isNew) {
                $result['created']++;
            } else {
                $result['updated']++;
            }
        }

        return $result;
    }

    /**
     * Registra o motivo de descarte das fontes Gupy sem alterar os critérios.
     * @param array{created:int,updated:int,skipped:int} $result
     * @param array<string,mixed> $data
     */
    private function skip(array &$result, string $sourceName, array $data, string $reason): void
    {
        $result['skipped']++;
        if ($this->onSkip !== null) {
            ($this->onSkip)($reason, $data);
        }
        if (str_starts_with($sourceName, 'gupy-')) {
            Log::warning('Gupy: vaga ignorada pelo importador.', [
                'source' => $sourceName,
                'reason' => $reason,
                'external_id' => $data['external_id'] ?? null,
                'title' => $data['title'] ?? null,
            ]);
        }
    }

    private function isValidApplicationUrl(string $url): bool
    {
        return $this->isValidHttpUrl($url);
    }

    private function isValidHttpUrl(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false
            && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);
    }

}
