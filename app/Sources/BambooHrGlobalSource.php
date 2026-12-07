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

class BambooHrGlobalSource implements VacancySource
{
    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly array $companies,
        private readonly ?string $caBundle = null,
        private readonly int $maxJobs = 3000,
        private readonly int $maxJobsPerTenant = 200,
        private readonly int $requestDelayMs = 150,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'bamboohr-global';
    }

    public function fetch(): iterable
    {
        $vacancies = [];

        foreach ($this->companies as $tenant => $company) {
            if (count($vacancies) >= $this->maxJobs) {
                break;
            }

            $slug = strtolower(trim((string) ($company['slug'] ?? $tenant)));
            $companyName = trim((string) ($company['name'] ?? $tenant));

            if (!preg_match('/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/', $slug)) {
                Log::warning('BambooHR: identificador de tenant inválido.', [
                    'tenant' => $tenant,
                    'slug' => $slug,
                ]);
                continue;
            }

            try {
                $list = $this->http()->get("https://{$slug}.bamboohr.com/careers/list");
                $list->throw();
                $payload = $list->json();

                if (!is_array($payload) || !is_array($payload['result'] ?? null)) {
                    throw new RuntimeException('Resposta inválida da listagem pública BambooHR.');
                }

                $items = $payload['result'];
                $expectedCount = $payload['meta']['totalCount'] ?? null;
                if ($expectedCount !== null && (int) $expectedCount !== count($items)) {
                    throw new RuntimeException('Listagem BambooHR incompleta: totalCount diferente da quantidade recebida.');
                }

                $processed = 0;
                $seen = [];

                foreach ($items as $item) {
                    if (count($vacancies) >= $this->maxJobs || $processed >= $this->maxJobsPerTenant) {
                        break;
                    }
                    if (!is_array($item)) {
                        continue;
                    }

                    $id = trim((string) ($item['id'] ?? ''));
                    if ($id === '' || !ctype_digit($id) || isset($seen[$id])) {
                        continue;
                    }
                    $seen[$id] = true;
                    $processed++;

                    try {
                        $detailResponse = $this->http()->get(
                            "https://{$slug}.bamboohr.com/careers/{$id}/detail"
                        );
                        if (in_array($detailResponse->status(), [404, 410], true)) {
                            continue;
                        }
                        $detailResponse->throw();
                        $detailPayload = $detailResponse->json();
                        $detail = is_array($detailPayload['result']['jobOpening'] ?? null)
                            ? $detailPayload['result']['jobOpening']
                            : null;

                        if ($detail === null) {
                            continue;
                        }

                        $vacancy = $this->normalizeJob($item, $detail, $slug, $companyName, $id);
                        if ($vacancy !== null) {
                            $vacancies[] = $vacancy;
                        }
                    } catch (Throwable $exception) {
                        Log::warning('BambooHR: falha isolada ao consultar vaga.', [
                            'tenant' => $slug,
                            'job_id' => $id,
                            'error' => $exception->getMessage(),
                        ]);
                    }

                    $this->delay();
                }
            } catch (Throwable $exception) {
                Log::warning('BambooHR: falha isolada ao consultar tenant.', [
                    'tenant' => $slug,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return $vacancies;
    }

    private function normalizeJob(
        array $item,
        array $detail,
        string $slug,
        string $companyName,
        string $id
    ): ?array {
        $title = trim((string) ($detail['jobOpeningName'] ?? $item['jobOpeningName'] ?? ''));
        $description = $this->cleanHtml((string) ($detail['description'] ?? ''));
        $publishedAt = $this->normalizeDate($detail['datePosted'] ?? null);

        if ($title === '' || $description === '' || $publishedAt === null) {
            return null;
        }

        $office = is_array($detail['location'] ?? null) ? $detail['location'] : [];
        $atsLocation = is_array($detail['atsLocation'] ?? null) ? $detail['atsLocation'] : [];
        $country = $this->value($office, ['addressCountry', 'country'])
            ?: $this->value($atsLocation, ['country', 'countryName', 'countryCode']);
        $countryNormalized = Str::ascii(Str::lower($country));

        if (!in_array($countryNormalized, ['brazil', 'brasil', 'br'], true)) {
            return null;
        }

        $city = $this->value($office, ['city']) ?: $this->value($atsLocation, ['city']);
        $state = $this->value($office, ['state', 'region']) ?: $this->value($atsLocation, ['state', 'province', 'region']);
        $location = implode(', ', array_filter([$city, $state, 'Brasil']));

        $locationType = (string) ($detail['locationType'] ?? $item['locationType'] ?? '');
        $isRemote = ($detail['isRemote'] ?? $item['isRemote'] ?? false) === true || $locationType === '1';
        $workModel = $isRemote ? 'Remoto' : $this->locationFilter->classifyWorkModel(
            $title,
            $location,
            $description
        );

        if (!$this->locationFilter->isEligibleForCollection($location, $title, $description, $workModel)) {
            return null;
        }

        $url = trim((string) ($detail['jobOpeningShareUrl'] ?? ''));
        if ($url === '' || parse_url($url, PHP_URL_HOST) !== $slug . '.bamboohr.com') {
            $url = "https://{$slug}.bamboohr.com/careers/{$id}";
        }

        return [
            'title' => $title,
            'company' => $companyName,
            'description' => $description,
            'location' => $location,
            'work_model' => $workModel,
            'employment_type' => $this->normalizeEmployment($detail['employmentStatusLabel'] ?? $item['employmentStatusLabel'] ?? null),
            'salary' => $this->normalizeSalary($detail['compensation'] ?? null),
            'application_url' => $url,
            'external_id' => $slug . ':' . $id,
            'original_published_at' => $publishedAt,
        ];
    }

    private function value(array $data, array $keys): string
    {
        foreach ($keys as $key) {
            $value = $data[$key] ?? null;
            if (is_string($value) || is_numeric($value)) {
                return trim((string) $value);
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

    private function normalizeEmployment(mixed $type): ?string
    {
        $value = Str::lower(trim((string) $type));
        if ($value === '') {
            return null;
        }
        return match ($value) {
            'full-time', 'full time' => 'Tempo integral',
            'part-time', 'part time' => 'Meio período',
            'intern', 'internship' => 'Estágio',
            'contract', 'contractor' => 'Contrato',
            'temporary' => 'Temporário',
            default => Str::headline($value),
        };
    }

    private function normalizeSalary(mixed $salary): ?string
    {
        return is_string($salary) && trim($salary) !== '' ? trim($salary) : null;
    }

    private function cleanHtml(string $html): string
    {
        $html = preg_replace('/<\s*br\s*\/?>|<\/\s*(p|div|li|h[1-6])\s*>/i', "\n", $html);
        $html = preg_replace('/<\s*li\b[^>]*>/i', "\n- ", $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\n{3,}/', "\n\n", preg_replace('/[ \t]+/', ' ', $text)));
    }

    private function http()
    {
        return Http::timeout(30)
            ->acceptJson()
            ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)'])
            ->withOptions(['verify' => $this->caBundle ?: true]);
    }

    private function delay(): void
    {
        if ($this->requestDelayMs > 0) {
            usleep($this->requestDelayMs * 1000);
        }
    }
}
