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

class PersonioGlobalSource implements VacancySource
{
    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly array $companies,
        private readonly ?string $caBundle = null,
        private readonly int $maxJobs = 3000,
        private readonly string $language = 'pt',
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'personio-global';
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
            $domain = strtolower(trim((string) ($company['domain'] ?? 'personio.de')));

            if (
                !preg_match('/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/', $slug)
                || !in_array($domain, ['personio.de', 'personio.com'], true)
            ) {
                Log::warning('Personio: configuração de tenant inválida.', [
                    'tenant' => $tenant,
                    'domain' => $domain,
                ]);
                continue;
            }

            $feedUrl = "https://{$slug}.jobs.{$domain}/xml?language=" . rawurlencode($this->language);

            try {
                $xml = $this->getFeed($feedUrl);
                foreach ($this->parseFeed($xml, $slug, $companyName, $domain) as $vacancy) {
                    if (count($vacancies) >= $this->maxJobs) {
                        break 2;
                    }

                    $vacancies[] = $vacancy;
                }
            } catch (Throwable $exception) {
                Log::warning('Personio: falha isolada ao consultar tenant.', [
                    'tenant' => $tenant,
                    'feed_url' => $feedUrl,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return $vacancies;
    }

    private function getFeed(string $url): string
    {
        $response = Http::timeout(45)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)',
                'Accept' => 'application/xml, text/xml;q=0.9',
            ])
            ->withOptions(['verify' => $this->caBundle ?: true])
            ->get($url);

        $response->throw();
        $body = $response->body();

        if (trim($body) === '') {
            throw new RuntimeException('Feed XML vazio.');
        }

        return $body;
    }

    private function parseFeed(
        string $xml,
        string $tenant,
        string $companyName,
        string $domain
    ): array {
        $previous = libxml_use_internal_errors(true);

        try {
            $document = new DOMDocument();
            if (!$document->loadXML($xml, LIBXML_NONET | LIBXML_NOBLANKS)) {
                throw new RuntimeException('XML inválido recebido do Personio.');
            }

            $xpath = new DOMXPath($document);
            $positions = $xpath->query('//*[local-name()="position"]');

            if ($positions === false) {
                throw new RuntimeException('Não foi possível ler as posições do Personio.');
            }

            $vacancies = [];

            foreach ($positions as $position) {
                if (!$position instanceof DOMElement) {
                    continue;
                }

                $vacancy = $this->normalizePosition(
                    $xpath,
                    $position,
                    $tenant,
                    $companyName,
                    $domain
                );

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

    private function normalizePosition(
        DOMXPath $xpath,
        DOMElement $position,
        string $tenant,
        string $companyName,
        string $domain
    ): ?array {
        $id = $this->value($xpath, './*[local-name()="id"]', $position);
        $title = $this->value($xpath, './*[local-name()="name"]', $position);
        $publishedAt = $this->normalizeDate(
            $this->value($xpath, './*[local-name()="createdAt"]', $position)
        );

        if ($id === '' || $title === '' || $publishedAt === null) {
            return null;
        }

        $description = $this->description($xpath, $position);
        if ($description === '') {
            return null;
        }

        $office = $this->value($xpath, './*[local-name()="office"]', $position);
        $additionalOffices = $this->values(
            $xpath,
            './*[local-name()="additionalOffices"]//*[self::*]',
            $position
        );
        $locations = array_values(array_unique(array_filter(
            array_merge([$office], $additionalOffices),
            static fn (string $value): bool => trim($value) !== ''
        )));
        $location = implode(' / ', $locations);

        $workModel = $this->locationFilter->classifyWorkModel(
            $title,
            $location,
            $description
        );

        if (
            $workModel === null
            && preg_match('/\b(remote|remoto|home office)\b/i', $location . ' ' . $description)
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

        $employmentType = $this->normalizeEmployment(
            $this->value($xpath, './*[local-name()="employmentType"]', $position)
        );
        $schedule = $this->normalizeSchedule(
            $this->value($xpath, './*[local-name()="schedule"]', $position)
        );
        $seniority = $this->normalizeSeniority(
            $this->value($xpath, './*[local-name()="seniority"]', $position)
        );
        $experience = $this->value(
            $xpath,
            './*[local-name()="yearsOfExperience"]',
            $position
        );

        $metadata = array_filter([
            $seniority !== null ? 'Senioridade informada pelo Personio: ' . $seniority : null,
            $experience !== '' ? 'Experiência informada pelo Personio: ' . $this->normalizeExperience($experience) : null,
        ]);
        if ($metadata !== []) {
            $description .= "\n\n" . implode("\n", $metadata);
        }

        $jobUrl = "https://{$tenant}.jobs.{$domain}/job/" . rawurlencode($id);

        return [
            'title' => $title,
            'company' => $companyName,
            'description' => $description,
            'location' => $location !== '' ? $location : null,
            'work_model' => $workModel,
            'employment_type' => implode(' / ', array_filter([$employmentType, $schedule])) ?: null,
            'salary' => null,
            'application_url' => $jobUrl,
            'external_id' => $tenant . ':' . $id,
            'original_published_at' => $publishedAt,
        ];
    }

    private function description(DOMXPath $xpath, DOMElement $position): string
    {
        $nodes = $xpath->query(
            './*[local-name()="jobDescriptions"]//*[local-name()="jobDescription"]',
            $position
        );

        if ($nodes === false) {
            return '';
        }

        $sections = [];

        foreach ($nodes as $node) {
            if (!$node instanceof DOMElement) {
                continue;
            }

            $heading = $this->value($xpath, './*[local-name()="name"]', $node);
            $html = $this->value($xpath, './*[local-name()="value"]', $node);
            $text = $this->cleanHtml($html);

            if ($text === '') {
                continue;
            }

            $sections[] = ($heading !== '' ? $heading . "\n" : '') . $text;
        }

        return trim(implode("\n\n", $sections));
    }

    private function value(DOMXPath $xpath, string $query, DOMElement $context): string
    {
        $node = $xpath->query($query, $context)?->item(0);

        return $node !== null
            ? trim(html_entity_decode($node->textContent, ENT_QUOTES | ENT_HTML5, 'UTF-8'))
            : '';
    }

    private function values(DOMXPath $xpath, string $query, DOMElement $context): array
    {
        $nodes = $xpath->query($query, $context);
        if ($nodes === false) {
            return [];
        }

        $values = [];
        foreach ($nodes as $node) {
            $value = trim(html_entity_decode($node->textContent, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($value !== '') {
                $values[] = $value;
            }
        }

        return $values;
    }

    private function normalizeDate(string $date): ?string
    {
        if ($date === '') {
            return null;
        }

        try {
            return CarbonImmutable::parse($date, 'UTC')->toIso8601String();
        } catch (Throwable) {
            return null;
        }
    }

    private function normalizeEmployment(string $type): ?string
    {
        return match (Str::lower(trim($type))) {
            'permanent' => 'Efetivo',
            'intern' => 'Estágio',
            'trainee' => 'Trainee',
            'freelance' => 'Freelance',
            default => trim($type) !== '' ? Str::headline($type) : null,
        };
    }

    private function normalizeSchedule(string $schedule): ?string
    {
        return match (Str::lower(trim($schedule))) {
            'full-time' => 'Tempo integral',
            'part-time' => 'Meio período',
            default => trim($schedule) !== '' ? Str::headline($schedule) : null,
        };
    }

    private function normalizeSeniority(string $seniority): ?string
    {
        return match (Str::lower(trim($seniority))) {
            'entry-level' => 'Júnior / entrada',
            'experienced' => 'Experiente',
            'executive' => 'Executivo',
            'student' => 'Estudante',
            default => trim($seniority) !== '' ? Str::headline($seniority) : null,
        };
    }

    private function normalizeExperience(string $experience): string
    {
        return match (Str::lower(trim($experience))) {
            'lt-1' => 'menos de 1 ano',
            '1-2' => '1 a 2 anos',
            '2-5' => '2 a 5 anos',
            '5-7' => '5 a 7 anos',
            '7-10' => '7 a 10 anos',
            '10-15' => '10 a 15 anos',
            'gt-15' => 'mais de 15 anos',
            default => $experience,
        };
    }

    private function cleanHtml(string $html): string
    {
        $html = preg_replace(
            '/<\s*br\s*\/?\s*>|<\/\s*(p|div|li|h[1-6])\s*>/i',
            "\n",
            $html
        );
        $html = preg_replace('/<\s*li\b[^>]*>/i', "\n- ", $html);
        $text = html_entity_decode(
            strip_tags($html),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        return trim(preg_replace('/\n{3,}/', "\n\n", preg_replace('/[ \t]+/', ' ', $text)));
    }
}
