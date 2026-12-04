<?php

namespace App\Sources;

use App\Contracts\VacancySource;
use App\Services\VacancyLocationFilter;
use Illuminate\Support\Facades\Http;

class EightfoldSource implements VacancySource
{
    private readonly VacancyLocationFilter $filter;

    public function __construct(
        private readonly string $companyKey,
        private readonly string $tenant,
        private readonly string $domain,
        private readonly string $companyName,
        private readonly ?string $careerUrl = null,
        private readonly ?string $caBundle = null,
        private readonly int $maxJobs = 300,
        private readonly int $initialLookbackDays = 60,
        private readonly int $requestDelayMs = 150,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->filter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'eightfold-' . $this->companyKey;
    }

    public function fetch(): iterable
    {
        $baseUrl = 'https://' . $this->tenant . '.eightfold.ai';
        $start = 0;
        $processed = 0;
        $total = 0;
        $results = [];
        $seen = [];
        $cutoff = now()->subDays($this->initialLookbackDays)->timestamp;

        while ($processed < $this->maxJobs) {
            $response = Http::acceptJson()
                ->timeout(60)
                ->withHeaders([
                    'User-Agent' => 'TI-Vagas/1.0',
                    'Referer' => $this->careerUrl ?? ($baseUrl . '/careers'),
                ])
                ->withOptions(['verify' => $this->caBundle ?: true])
                ->get($baseUrl . '/api/pcsx/search', [
                    'domain' => $this->domain,
                    'query' => '',
                    'location' => '',
                    'start' => $start,
                    'num' => 10,
                    'sort_by' => 'timestamp',
                ]);

            if (!$response->successful()) {
                break;
            }

            $positions = $response->json('data.positions', []);
            $total = (int) $response->json('data.count', $total);

            if (!is_array($positions) || $positions === []) {
                break;
            }

            foreach ($positions as $position) {
                if ($processed >= $this->maxJobs) {
                    break;
                }
                if (!is_array($position)) {
                    continue;
                }

                $id = trim((string) ($position['id'] ?? $position['positionId'] ?? ''));
                $title = trim((string) ($position['name'] ?? $position['posting_name'] ?? $position['title'] ?? ''));

                if ($id === '' || $title === '' || isset($seen[$id])) {
                    continue;
                }

                $seen[$id] = true;
                $processed++;

                $location = $this->locations(
                    $position['standardizedLocations']
                        ?? $position['locations']
                        ?? $position['primaryLocation']
                        ?? $position['primary_location']
                        ?? []
                );

                $description = $this->clean((string) (
                    $position['job_description']
                        ?? $position['jobDescription']
                        ?? ''
                ));
                $detailData = [];

                if ($description === '') {
                    $detail = Http::acceptJson()
                        ->timeout(60)
                        ->withHeaders([
                            'User-Agent' => 'TI-Vagas/1.0',
                            'Referer' => $this->careerUrl ?? ($baseUrl . '/careers'),
                        ])
                        ->withOptions(['verify' => $this->caBundle ?: true])
                        ->get($baseUrl . '/api/pcsx/position_details', [
                            'domain' => $this->domain,
                            'position_id' => $id,
                        ]);

                    if (!$detail->successful()) {
                        continue;
                    }

                    $detailData = $detail->json('data', []);
                    if (!is_array($detailData)) {
                        continue;
                    }

                    $description = $this->clean((string) (
                        $detailData['jobDescription']
                            ?? $detailData['job_description']
                            ?? $detailData['description']
                            ?? ''
                    ));

                    if ($description === '') {
                        continue;
                    }
                }

                if (!$this->isBrazilPosition($position, $location)) {
                    continue;
                }

                $language = (string) (
                    $position['language']
                        ?? $position['locale']
                        ?? $detailData['language']
                        ?? $detailData['locale']
                        ?? ''
                );
                if (!$this->isPortugueseContent($description, $language)) {
                    continue;
                }

                if (!$this->isTechnologyRole($title . ' ' . $description)) {
                    continue;
                }

                if ($this->isClearlySenior($title)) {
                    continue;
                }

                $publishedAt = $this->publishedTimestamp($position);
                if ($publishedAt === null || $publishedAt < $cutoff) {
                    continue;
                }

                $workLocationOption = (string) (
                    $position['workLocationOption']
                        ?? $position['work_location_option']
                        ?? $position['locationFlexibility']
                        ?? $position['location_flexibility']
                        ?? ''
                );
                $classificationText = trim($description . ' ' . $workLocationOption);
                $workModel = $this->filter->classifyWorkModel($title, $location, $classificationText);
                if (!$this->filter->isEligibleForCollection($location, $title, $classificationText, $workModel)) {
                    continue;
                }

                $url = trim((string) (
                    $position['canonicalPositionUrl']
                        ?? $position['canonical_position_url']
                        ?? $position['positionUrl']
                        ?? $position['position_url']
                        ?? ''
                ));

                if ($url === '') {
                    $url = $baseUrl . '/careers/job/' . rawurlencode($id);
                } elseif (!filter_var($url, FILTER_VALIDATE_URL)) {
                    $url = $baseUrl . '/' . ltrim($url, '/');
                }

                $results[] = [
                    'title' => $title,
                    'company' => $this->companyName,
                    'description' => $description,
                    'location' => $location !== '' ? $location : null,
                    'work_model' => $workModel,
                    'employment_type' => $position['employmentType'] ?? $position['employment_type'] ?? null,
                    'salary' => null,
                    'application_url' => $url,
                    'external_id' => $this->companyKey . ':' . $id,
                    'original_published_at' => date(DATE_ATOM, $publishedAt),
                ];
            }

            $start += count($positions);
            if (($total > 0 && $start >= $total) || count($positions) < 10) {
                break;
            }

            if ($this->requestDelayMs > 0) {
                usleep($this->requestDelayMs * 1000);
            }
        }

        return $results;
    }

    private function isBrazilPosition(array $position, string $location): bool
    {
        $countryCode = strtoupper(trim((string) (
            $position['countryCode']
                ?? $position['country_code']
                ?? $position['country']
                ?? ''
        )));

        if ($countryCode !== '') {
            return in_array($countryCode, ['BR', 'BRA', 'BRAZIL', 'BRASIL'], true);
        }

        $locationData = $position['standardizedLocations']
            ?? $position['locations']
            ?? $position['primaryLocation']
            ?? $position['primary_location']
            ?? [];

        if (is_array($locationData)) {
            foreach ($locationData as $item) {
                if (is_array($item)) {
                    $code = strtoupper(trim((string) (
                        $item['countryCode']
                            ?? $item['country_code']
                            ?? $item['country_code_iso']
                            ?? ''
                    )));
                    if ($code !== '') {
                        if (in_array($code, ['BR', 'BRA', 'BRAZIL', 'BRASIL'], true)) {
                            return true;
                        }
                        continue;
                    }
                }
            }
        }

        return preg_match('/\\b(brazil|brasil)\\b/i', $location) === 1;
    }

    private function isPortugueseContent(string $description, string $language): bool
    {
        $language = strtolower(str_replace('_', '-', trim($language)));

        if ($language !== '') {
            return str_starts_with($language, 'pt');
        }

        // Fail closed when the ATS does not declare a language: require clear
        // Portuguese-language evidence instead of accepting English/global copy.
        $text = mb_strtolower(strip_tags($description), 'UTF-8');
        $markers = [
            ' de ', ' da ', ' do ', ' das ', ' dos ', ' para ', ' com ',
            ' que ', ' uma ', ' um ', ' você ', ' suas ', ' seus ',
            ' experiência ', ' conhecimento ', ' responsável ', ' trabalhar ',
            ' desenvolvimento ', ' requisitos ', ' desejável ', ' habilidades ',
            ' buscamos ', ' oferecemos ', ' atividades ', ' será ',
        ];

        $matches = 0;
        foreach ($markers as $marker) {
            if (str_contains(' ' . $text . ' ', $marker)) {
                $matches++;
            }
        }

        return $matches >= 3;
    }

    private function isTechnologyRole(string $text): bool
    {
        return preg_match(
            '/software engineer|engenharia de software|desenvolvedor|desenvolvedora|programador|programadora|backend|back-end|frontend|front-end|full.?stack|php|laravel|\.net|dotnet|java|python|javascript|typescript|devops|sre|infraestrutura|infrastructure|network engineer|engenheiro de redes|redes|cybersecurity|cyber security|seguranca da informacao|qa engineer|quality assurance|test engineer|technical support|suporte tecnico|analista de sistemas|systems analyst|database administrator|administrador de banco de dados|cloud engineer|engenheiro cloud/i',
            $text
        ) === 1;
    }

    private function isClearlySenior(string $title): bool
    {
        return preg_match(
            '/\b(senior|sênior|sr\.?|pleno|mid.?level|staff|principal|lead|manager|gerente|director|diretor|specialist|especialista|expert|iii|iv)\b/i',
            $title
        ) === 1;
    }

    private function publishedTimestamp(array $position): ?int
    {
        $value = $position['postedTs']
            ?? $position['creationTs']
            ?? $position['t_create']
            ?? $position['createdAt']
            ?? null;

        if (is_numeric($value)) {
            $timestamp = (int) $value;
            if ($timestamp > 9999999999) {
                $timestamp = (int) floor($timestamp / 1000);
            }

            return $timestamp > 0 ? $timestamp : null;
        }

        if (is_string($value) && trim($value) !== '') {
            try {
                return (new \DateTimeImmutable($value))->getTimestamp();
            } catch (\Throwable) {
                return null;
            }
        }

        return null;
    }

    private function locations(mixed $value): string
    {
        if (is_string($value)) {
            return trim($value);
        }

        if (!is_array($value)) {
            return '';
        }

        $locations = [];
        foreach ($value as $item) {
            if (is_string($item)) {
                $locations[] = trim($item);
            } elseif (is_array($item)) {
                $parts = array_filter([
                    $item['name'] ?? null,
                    $item['city'] ?? null,
                    $item['state'] ?? null,
                    $item['country'] ?? null,
                    $item['label'] ?? null,
                ]);
                $locations[] = trim(implode(', ', array_unique($parts)));
            }
        }

        return implode(', ', array_filter(array_unique($locations)));
    }

    private function clean(string $description): string
    {
        $description = html_entity_decode($description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $description = preg_replace(
            '/<\s*br\s*\/?>|<\/\s*(p|div|h[1-6]|li)\s*>/i',
            "\n",
            $description
        );
        $description = trim(strip_tags($description));
        $description = html_entity_decode($description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $description = preg_replace('/[ \t]+/', ' ', $description);

        return trim(preg_replace('/ *\n */', "\n", $description));
    }
}
