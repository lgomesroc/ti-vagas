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

class TrakstarHireGlobalSource implements VacancySource
{
    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly array $companies,
        private readonly ?string $caBundle = null,
        private readonly int $maxJobs = 3000,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'trakstar-hire-global';
    }

    public function fetch(): iterable
    {
        $vacancies = [];

        foreach ($this->companies as $tenant => $company) {
            if (count($vacancies) >= $this->maxJobs) {
                break;
            }

            $feedUrl = $company['feed_url'] ?? null;
            $companyName = trim((string) ($company['name'] ?? $tenant));

            if (!is_string($feedUrl) || !$this->isValidUrl($feedUrl)) {
                Log::warning('Trakstar Hire: configuração de feed inválida.', [
                    'tenant' => $tenant,
                    'feed_url' => $feedUrl,
                ]);
                continue;
            }

            try {
                $response = Http::timeout(45)
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)',
                        'Accept' => 'application/rss+xml, application/xml, text/xml',
                    ])
                    ->withOptions([
                        'verify' => $this->caBundle ?: true,
                    ])
                    ->get($feedUrl);

                $response->throw();

                $xml = $response->body();

                if (trim($xml) === '') {
                    throw new RuntimeException('Feed RSS vazio.');
                }

                foreach ($this->parseFeed($xml, (string) $tenant, $companyName) as $vacancy) {
                    if (count($vacancies) >= $this->maxJobs) {
                        break 2;
                    }

                    $vacancies[] = $vacancy;
                }
            } catch (Throwable $exception) {
                Log::warning('Trakstar Hire: falha isolada ao consultar tenant.', [
                    'tenant' => $tenant,
                    'feed_url' => $feedUrl,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return $vacancies;
    }

    private function parseFeed(string $xml, string $tenant, string $companyName): array
    {
        $previous = libxml_use_internal_errors(true);

        try {
            $document = new DOMDocument();
            $loaded = $document->loadXML($xml, LIBXML_NONET | LIBXML_NOBLANKS);

            if (!$loaded) {
                throw new RuntimeException('XML inválido recebido do Trakstar Hire.');
            }

            $xpath = new DOMXPath($document);
            $items = $xpath->query('//*[local-name()="channel"]/*[local-name()="item"]');

            if ($items === false) {
                throw new RuntimeException('Não foi possível ler os itens do RSS Trakstar Hire.');
            }

            $vacancies = [];

            foreach ($items as $item) {
                if (!$item instanceof DOMElement) {
                    continue;
                }

                $vacancy = $this->normalizeItem($xpath, $item, $tenant, $companyName);

                if ($vacancy !== null) {
                    $vacancies[] = $vacancy;
                }
            }

            return $vacancies;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    private function normalizeItem(
        DOMXPath $xpath,
        DOMElement $item,
        string $tenant,
        string $companyName
    ): ?array {
        $title = $this->nodeValue($xpath, './*[local-name()="title"]', $item);
        $description = $this->cleanDescription(
            $this->nodeValue($xpath, './*[local-name()="description"]', $item)
        );
        $url = $this->normalizePostingUrl(
            $this->nodeValue($xpath, './*[local-name()="link"]', $item),
            $tenant
        );
        $guid = $this->nodeValue($xpath, './*[local-name()="guid"]', $item);
        $publishedAt = $this->normalizePublicationDate(
            $this->nodeValue($xpath, './*[local-name()="pubDate"]', $item)
        );

        if ($title === '' || $description === '' || $url === null || $publishedAt === null) {
            return null;
        }

        $city = $this->nodeValue($xpath, './/*[local-name()="locationCity"]', $item);
        $state = $this->nodeValue($xpath, './/*[local-name()="locationState"]', $item);
        $country = $this->nodeValue($xpath, './/*[local-name()="locationCountry"]', $item);

        $locationParts = array_values(array_unique(array_filter(
            array_map('trim', [$city, $state, $country]),
            static fn (string $value): bool => $value !== ''
        )));
        $location = implode(', ', $locationParts);

        $normalizedLocation = Str::ascii(mb_strtolower($location));
        $isBrazil = str_contains($normalizedLocation, 'brazil')
            || str_contains($normalizedLocation, 'brasil')
            || in_array($normalizedLocation, ['br', 'remote - br'], true);

        // O feed é por empresa, mas pode conter oportunidades de outros países.
        // O TI Vagas só importa oportunidades compatíveis com o Brasil.
        if (!$isBrazil) {
            return null;
        }

        $workModel = $this->locationFilter->classifyWorkModel(
            $title,
            $location,
            $description
        );

        if (
            $workModel === null
            && preg_match('/\b(remote|remoto|fully remote)\b/i', $location)
        ) {
            $workModel = 'Remoto';
        }

        if (!$this->locationFilter->isEligibleForCollection(
            $location,
            $title,
            $description,
            $workModel
        )) {
            return null;
        }

        $positionType = Str::lower(trim(
            $this->nodeValue($xpath, './/*[local-name()="positionType"]', $item)
        ));

        $employmentType = match ($positionType) {
            'full_time' => 'Tempo integral',
            'part_time' => 'Meio período',
            'contract' => 'Contrato',
            default => $positionType !== '' ? $positionType : null,
        };

        $jobId = $this->extractJobId($url, $guid);

        return [
            'title' => $title,
            'company' => $companyName,
            'description' => $description,
            'location' => $location !== '' ? $location : null,
            'work_model' => $workModel,
            'employment_type' => $employmentType,
            'salary' => null,
            'application_url' => $url,
            'external_id' => $tenant . ':' . $jobId,
            'original_published_at' => $publishedAt,
        ];
    }

    private function nodeValue(
        DOMXPath $xpath,
        string $query,
        DOMElement $context
    ): string {
        $node = $xpath->query($query, $context)?->item(0);

        return $node !== null
            ? trim(html_entity_decode($node->textContent, ENT_QUOTES | ENT_HTML5, 'UTF-8'))
            : '';
    }

    private function normalizePostingUrl(string $url, string $tenant): ?string
    {
        $url = trim($url);

        if ($url === '' || !$this->isValidUrl($url)) {
            return null;
        }

        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $allowedHosts = [
            $tenant . '.hire.trakstar.com',
            $tenant . '.recruiterbox.com',
        ];

        return in_array($host, $allowedHosts, true) ? $url : null;
    }

    private function extractJobId(string $url, string $guid): string
    {
        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
        $segments = explode('/', $path);
        $lastSegment = end($segments);

        if (is_string($lastSegment) && $lastSegment !== '' && $lastSegment !== 'jobs') {
            return $lastSegment;
        }

        if ($guid !== '') {
            return hash('sha256', $guid);
        }

        return hash('sha256', $url);
    }

    private function normalizePublicationDate(string $date): ?string
    {
        if ($date === '') {
            return null;
        }

        try {
            // Preserva o dia civil publicado no RSS. Converter diretamente
            // o offset para UTC poderia deslocar a vaga para o dia anterior.
            $calendarDate = CarbonImmutable::parse($date)->format('Y-m-d');

            return CarbonImmutable::parse($calendarDate . ' 00:00:00', 'UTC')
                ->toIso8601String();
        } catch (Throwable) {
            return null;
        }
    }

    private function cleanDescription(string $content): string
    {
        $content = html_entity_decode(
            $content,
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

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

    private function isValidUrl(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false
            && in_array(
                strtolower((string) parse_url($url, PHP_URL_SCHEME)),
                ['http', 'https'],
                true
            );
    }
}
