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
use Throwable;

class BreezyHrGlobalSource implements VacancySource
{
    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly array $companies,
        private readonly ?string $caBundle = null,
        private readonly int $maxJobs = 100,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'breezy-hr-global';
    }

    public function fetch(): iterable
    {
        $vacancies = [];

        foreach ($this->companies as $tenant => $company) {
            if (count($vacancies) >= $this->maxJobs) {
                break;
            }

            $slug = strtolower(trim((string) ($company['slug'] ?? $tenant)));
            if (!preg_match('/^[a-z0-9-]+$/', $slug)) {
                Log::warning('Breezy HR: identificador de tenant inválido.', [
                    'tenant' => $tenant,
                    'slug' => $slug,
                ]);
                continue;
            }

            $feedUrl = 'https://' . $slug . '.breezy.hr/json';
            $companyName = trim((string) ($company['name'] ?? $tenant));

            try {
                $response = $this->http()
                    ->acceptJson()
                    ->get($feedUrl);

                $response->throw();
                $items = $response->json();

                if (!is_array($items) || !array_is_list($items)) {
                    throw new RuntimeException('Feed JSON inválido recebido do Breezy HR.');
                }

                foreach ($items as $item) {
                    if (count($vacancies) >= $this->maxJobs) {
                        break 2;
                    }

                    if (!is_array($item)) {
                        continue;
                    }

                    $locationData = $this->extractLocations($item);
                    if (!$locationData['is_brazil']) {
                        continue;
                    }

                    try {
                        $vacancy = $this->normalizeItem(
                            $item,
                            $slug,
                            $companyName,
                            $locationData
                        );

                        if ($vacancy !== null) {
                            $vacancies[] = $vacancy;
                        }
                    } catch (Throwable $exception) {
                        Log::warning('Breezy HR: falha isolada ao processar vaga.', [
                            'tenant' => $slug,
                            'job_id' => $item['id'] ?? null,
                            'error' => $exception->getMessage(),
                        ]);
                    }
                }
            } catch (Throwable $exception) {
                Log::warning('Breezy HR: falha isolada ao consultar tenant.', [
                    'tenant' => $slug,
                    'feed_url' => $feedUrl,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return $vacancies;
    }

    private function normalizeItem(
        array $item,
        string $tenant,
        string $companyName,
        array $locationData
    ): ?array {
        $title = trim((string) ($item['name'] ?? ''));
        $jobUrl = $this->normalizePostingUrl((string) ($item['url'] ?? ''), $tenant);
        $externalId = trim((string) ($item['id'] ?? $item['friendly_id'] ?? ''));

        if ($title === '' || $jobUrl === null || $externalId === '') {
            return null;
        }

        $details = $this->fetchDetails($jobUrl);
        if ($details === null || $details['description'] === '') {
            return null;
        }

        $publishedAt = $this->normalizePublicationDate(
            $details['date_posted'] ?: (string) ($item['published_date'] ?? '')
        );

        if ($publishedAt === null) {
            return null;
        }

        $location = $locationData['location'];
        $workModel = $locationData['work_model'];

        if ($workModel === null) {
            $workModel = $this->locationFilter->classifyWorkModel(
                $title,
                $location,
                $details['description']
            );
        }

        if (!$this->locationFilter->isEligibleForCollection(
            $location,
            $title,
            $details['description'],
            $workModel
        )) {
            return null;
        }

        return [
            'title' => $title,
            'company' => $companyName,
            'description' => $details['description'],
            'location' => $location !== '' ? $location : null,
            'work_model' => $workModel,
            'employment_type' => $this->normalizeEmploymentType($item['type'] ?? null),
            'salary' => $this->normalizeSalary($details['salary'] ?? null, $item['salary'] ?? null),
            'application_url' => $jobUrl,
            'external_id' => $tenant . ':' . $externalId,
            'original_published_at' => $publishedAt,
        ];
    }

    private function fetchDetails(string $url): ?array
    {
        $response = $this->http()
            ->accept('text/html,application/xhtml+xml')
            ->get($url);

        $response->throw();

        $html = $response->body();
        if (trim($html) === '') {
            return null;
        }

        $previous = libxml_use_internal_errors(true);

        try {
            $document = new DOMDocument();
            if (!$document->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR)) {
                return null;
            }

            $xpath = new DOMXPath($document);
            $jobPosting = $this->findJobPostingJsonLd($xpath);

            $descriptionHtml = is_array($jobPosting)
                ? (string) ($jobPosting['description'] ?? '')
                : '';

            if ($descriptionHtml === '') {
                $descriptionHtml = $this->descriptionFromHtml($xpath);
            }

            return [
                'description' => $this->cleanDescription($descriptionHtml),
                'date_posted' => is_array($jobPosting)
                    ? (string) ($jobPosting['datePosted'] ?? '')
                    : '',
                'salary' => is_array($jobPosting)
                    ? $this->formatStructuredSalary($jobPosting['baseSalary'] ?? null)
                    : null,
            ];
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    private function findJobPostingJsonLd(DOMXPath $xpath): ?array
    {
        $scripts = $xpath->query('//script[@type="application/ld+json"]');
        if ($scripts === false) {
            return null;
        }

        foreach ($scripts as $script) {
            $decoded = json_decode($script->textContent, true);
            if (!is_array($decoded)) {
                continue;
            }

            $posting = $this->searchJobPosting($decoded);
            if ($posting !== null) {
                return $posting;
            }
        }

        return null;
    }

    private function searchJobPosting(array $data): ?array
    {
        $type = $data['@type'] ?? null;
        if (
            $type === 'JobPosting'
            || (is_array($type) && in_array('JobPosting', $type, true))
        ) {
            return $data;
        }

        foreach ($data as $value) {
            if (is_array($value)) {
                $posting = $this->searchJobPosting($value);
                if ($posting !== null) {
                    return $posting;
                }
            }
        }

        return null;
    }

    private function descriptionFromHtml(DOMXPath $xpath): string
    {
        $nodes = $xpath->query(
            '//*[contains(concat(" ", normalize-space(@class), " "), " description ")]'
        );

        if ($nodes === false || $nodes->length === 0) {
            return '';
        }

        $node = $nodes->item(0);
        if (!$node instanceof DOMElement) {
            return '';
        }

        $html = '';
        foreach ($node->childNodes as $child) {
            $html .= $node->ownerDocument?->saveHTML($child) ?: '';
        }

        return $html;
    }

    private function extractLocations(array $item): array
    {
        $rawLocations = is_array($item['locations'] ?? null)
            ? $item['locations']
            : [];

        if (is_array($item['location'] ?? null)) {
            $rawLocations[] = $item['location'];
        }

        $brazilLocations = [];
        $isBrazil = false;
        $isRemote = false;
        $isHybrid = false;

        foreach ($rawLocations as $rawLocation) {
            if (!is_array($rawLocation)) {
                continue;
            }

            $country = $this->nestedName($rawLocation['country'] ?? null);
            $state = $this->nestedName($rawLocation['state'] ?? null);
            $city = trim((string) ($rawLocation['city'] ?? ''));
            $name = trim((string) ($rawLocation['name'] ?? ''));

            $countryNormalized = Str::ascii(mb_strtolower($country));
            $nameNormalized = Str::ascii(mb_strtolower($name));
            $isLocationBrazil = in_array($countryNormalized, ['brazil', 'brasil', 'br'], true)
                || in_array($nameNormalized, ['brazil', 'brasil', 'br'], true)
                || str_contains($nameNormalized, 'brazil')
                || str_contains($nameNormalized, 'brasil');

            if ($isLocationBrazil) {
                $isBrazil = true;
                $parts = array_values(array_filter([$city, $state, $country]));
                $brazilLocations[] = $name !== '' ? $name : implode(', ', $parts);
            }

            $remoteDetails = $rawLocation['remote_details']['value'] ?? null;
            $remoteDetails = is_string($remoteDetails) ? strtolower($remoteDetails) : '';

            if ($remoteDetails === 'hybrid') {
                $isHybrid = true;
            } elseif (in_array($remoteDetails, ['remote', 'remote-location'], true)) {
                $isRemote = true;
            } elseif (($rawLocation['is_remote'] ?? false) === true) {
                $isRemote = true;
            }
        }

        $workModel = $isHybrid ? 'Híbrido' : ($isRemote ? 'Remoto' : null);
        $location = $workModel === 'Remoto'
            ? 'Brasil (remoto)'
            : implode(' / ', array_values(array_unique(array_filter($brazilLocations))));

        return [
            'is_brazil' => $isBrazil,
            'location' => $location,
            'work_model' => $workModel,
        ];
    }

    private function nestedName(mixed $value): string
    {
        if (is_array($value)) {
            return trim((string) ($value['name'] ?? ''));
        }

        return is_string($value) ? trim($value) : '';
    }

    private function normalizePostingUrl(string $url, string $tenant): ?string
    {
        $url = trim($url);
        if (
            filter_var($url, FILTER_VALIDATE_URL) === false
            || strtolower((string) parse_url($url, PHP_URL_SCHEME)) !== 'https'
            || strtolower((string) parse_url($url, PHP_URL_HOST)) !== $tenant . '.breezy.hr'
            || !str_starts_with((string) parse_url($url, PHP_URL_PATH), '/p/')
        ) {
            return null;
        }

        return $url;
    }

    private function normalizePublicationDate(string $date): ?string
    {
        if (trim($date) === '') {
            return null;
        }

        try {
            return CarbonImmutable::parse($date)->toIso8601String();
        } catch (Throwable) {
            return null;
        }
    }

    private function normalizeEmploymentType(mixed $type): ?string
    {
        $id = is_array($type) ? strtolower((string) ($type['id'] ?? '')) : strtolower((string) $type);

        return match ($id) {
            'fulltime', 'full_time', 'full-time' => 'Tempo integral',
            'parttime', 'part_time', 'part-time' => 'Meio período',
            'contract', 'contractor' => 'Contrato',
            'temporary', 'temp' => 'Temporário',
            'internship', 'intern' => 'Estágio',
            'other' => 'Outro',
            default => null,
        };
    }

    private function normalizeSalary(mixed $structured, mixed $feedSalary): ?string
    {
        if (is_string($feedSalary) && trim($feedSalary) !== '') {
            return trim($feedSalary);
        }

        if (is_string($structured) && trim($structured) !== '') {
            return trim($structured);
        }

        return null;
    }

    private function formatStructuredSalary(mixed $salary): ?string
    {
        if (!is_array($salary)) {
            return null;
        }

        $value = $salary['value'] ?? null;
        if (!is_array($value)) {
            return null;
        }

        $min = $value['minValue'] ?? null;
        $max = $value['maxValue'] ?? null;
        $currency = trim((string) ($salary['currency'] ?? $value['currency'] ?? ''));

        if ($min === null && $max === null) {
            return null;
        }

        $range = $min !== null && $max !== null
            ? $min . ' - ' . $max
            : (string) ($min ?? $max);

        return trim($range . ' ' . $currency);
    }

    private function cleanDescription(string $content): string
    {
        $content = html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $content = preg_replace(
            '/<\s*br\s*\/?>|<\/\s*p\s*>|<\/\s*div\s*>|<\/\s*h[1-6]\s*>/i',
            "\n",
            $content
        );
        $content = preg_replace('/<\s*li\b[^>]*>/i', "\n- ", $content);
        $content = strip_tags($content);
        $content = preg_replace('/[ \t]+/', ' ', $content);
        $content = preg_replace('/ *\n */', "\n", $content);
        $content = preg_replace('/\n{3,}/', "\n\n", $content);

        return trim($content);
    }

    private function http()
    {
        return Http::timeout(30)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)',
            ])
            ->withOptions([
                'verify' => $this->caBundle ?: true,
            ]);
    }
}
