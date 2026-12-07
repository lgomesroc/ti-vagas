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

class EmpregosComBrSource implements VacancySource
{
    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly ?string $caBundle = null,
        private readonly int $maxPages = 5,
        private readonly int $maxJobs = 100,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'empregos-com-br';
    }

    public function fetch(): iterable
    {
        $vacancies = [];
        $seen = [];

        for ($page = 1; $page <= $this->maxPages && count($vacancies) < $this->maxJobs; $page++) {
            $url = 'https://www.empregos.com.br/vagas/area/informaticati-e-internet';
            if ($page > 1) {
                $url .= '/' . $page;
            }

            try {
                $xpath = $this->xpath($this->get($url));
            } catch (\Throwable $exception) {
                Log::warning('Falha ao consultar a listagem de TI do Empregos.com.br.', [
                    'page' => $page,
                    'error' => $exception->getMessage(),
                ]);
                break;
            }

            $links = $xpath->query('//a[contains(@href, "/vaga/")]');
            if ($links === false || $links->length === 0) {
                break;
            }

            $pageUrls = [];
            foreach ($links as $link) {
                if (!$link instanceof DOMElement) {
                    continue;
                }

                $detailUrl = $this->absoluteUrl($link->getAttribute('href'));
                if ($detailUrl !== null && !isset($seen[$detailUrl])) {
                    $pageUrls[$detailUrl] = true;
                }
            }

            if ($pageUrls === []) {
                break;
            }

            foreach (array_keys($pageUrls) as $detailUrl) {
                if (count($vacancies) >= $this->maxJobs) {
                    break;
                }

                $seen[$detailUrl] = true;

                try {
                    $vacancy = $this->parseDetail($this->get($detailUrl), $detailUrl);
                    if ($vacancy !== null) {
                        $vacancies[] = $vacancy;
                    }
                } catch (\Throwable $exception) {
                    Log::warning('Falha ao coletar vaga no Empregos.com.br.', [
                        'url' => $detailUrl,
                        'error' => $exception->getMessage(),
                    ]);
                }
            }
        }

        return $vacancies;
    }

    private function get(string $url): string
    {
        $response = Http::timeout(40)
            ->withOptions(['verify' => $this->caBundle ?: true])
            ->withHeaders([
                'User-Agent' => 'TI-Vagas/1.0 (+https://github.com/lgomesroc/ti-vagas)',
                'Accept' => 'text/html,application/xhtml+xml',
            ])
            ->get($url);

        $response->throw();
        $html = $response->body();

        if (trim($html) === '') {
            throw new RuntimeException('O Empregos.com.br retornou conteúdo vazio.');
        }

        return $html;
    }

    private function parseDetail(string $html, string $url): ?array
    {
        $xpath = $this->xpath($html);
        $title = $this->nodeText($xpath, '//main//h1 | //h1');
        $company = $this->nodeText($xpath, '//*[self::h2 or self::h3][contains(normalize-space(.), "Sobre a empresa")]/following::*[self::h2 or self::h3][1]');
        if ($company === '') {
            $company = $this->nodeText($xpath, '//main//h2');
        }

        $body = $this->nodeText($xpath, '//body');
        $description = $this->sectionText($xpath, 'Descrição da vaga');
        if ($description === '') {
            $description = $body;
        }

        if ($title === '' || $company === '' || $description === '') {
            return null;
        }

        $publishedAt = $this->publicationDate($xpath, $body);
        if ($publishedAt === null) {
            Log::warning('Empregos.com.br: vaga sem data original verificável; ignorada.', [
                'title' => $title,
                'url' => $url,
            ]);
            return null;
        }

        $location = $this->fieldAfterLabel($xpath, 'Localidade');
        $workModel = $this->fieldAfterLabel($xpath, 'Tipo de vaga');
        if ($workModel === '') {
            $workModel = $this->locationFilter->classifyWorkModel($title, $location, $description) ?? '';
        }

        $workModel = $this->normalizeWorkModel($workModel);
        if (!$this->locationFilter->isEligibleForCollection($location, $title, $description, $workModel !== '' ? $workModel : null)) {
            return null;
        }

        $salary = $this->fieldAfterLabel($xpath, 'Remuneração');
        $applicationUrl = $this->applicationUrl($xpath) ?? $url;
        $path = (string) parse_url($url, PHP_URL_PATH);
        $id = preg_match('~^/vaga/(\\d+)(?:/|$)~', $path, $matches) === 1
            ? $matches[1]
            : basename(rtrim($path, '/'));

        return [
            'title' => $title,
            'company' => $company,
            'description' => $description,
            'location' => $location !== '' ? $location : null,
            'work_model' => $workModel !== '' ? $workModel : null,
            'employment_type' => null,
            'salary' => $salary !== '' ? $salary : null,
            'application_url' => $applicationUrl,
            'external_id' => $this->name() . ':' . $id,
            'original_published_at' => $publishedAt,
        ];
    }

    private function publicationDate(DOMXPath $xpath, string $body): ?string
    {
        foreach ([
            '//meta[@itemprop="datePosted"]/@content',
            '//meta[@property="article:published_time"]/@content',
            '//time[@itemprop="datePosted"]/@datetime',
            '//script[@type="application/ld+json"]',
        ] as $query) {
            $nodes = $xpath->query($query);
            if ($nodes === false) {
                continue;
            }

            foreach ($nodes as $node) {
                $value = trim((string) ($node->nodeValue ?? ''));
                if ($value === '') {
                    continue;
                }

                if (str_starts_with($query, '//script')) {
                    $data = json_decode($value, true);
                    $date = $this->findDatePosted($data);
                    if ($date !== null) {
                        try {
                            return CarbonImmutable::parse($date)->toIso8601String();
                        } catch (\Throwable) {
                        }
                    }
                    continue;
                }

                try {
                    return CarbonImmutable::parse($value)->toIso8601String();
                } catch (\Throwable) {
                }
            }
        }

        if (preg_match('/Publicada\s+(hoje|ontem|há\s+\d+\s+dias?)/iu', $body, $match)) {
            $label = Str::lower($match[1]);
            $date = CarbonImmutable::now();
            if ($label === 'ontem') {
                $date = $date->subDay();
            } elseif (preg_match('/há\s+(\d+)\s+dias?/u', $label, $days)) {
                $date = $date->subDays((int) $days[1]);
            }

            return $date->startOfDay()->toIso8601String();
        }

        return null;
    }

    private function findDatePosted(mixed $data): ?string
    {
        if (!is_array($data)) {
            return null;
        }

        if (isset($data['datePosted']) && is_string($data['datePosted'])) {
            return $data['datePosted'];
        }

        foreach ($data as $value) {
            $date = $this->findDatePosted($value);
            if ($date !== null) {
                return $date;
            }
        }

        return null;
    }

    private function fieldAfterLabel(DOMXPath $xpath, string $label): string
    {
        $query = '//*[normalize-space(text())="' . $label . '"]/following::*[self::h2 or self::h3 or self::p][1]';
        return $this->nodeText($xpath, $query);
    }

    private function sectionText(DOMXPath $xpath, string $heading): string
    {
        $query = '//*[self::h2 or self::h3][contains(normalize-space(.), "' . $heading . '")]/following-sibling::*[1]';
        return $this->nodeText($xpath, $query);
    }

    private function applicationUrl(DOMXPath $xpath): ?string
    {
        $nodes = $xpath->query('//a[@href]');
        if ($nodes === false) {
            return null;
        }

        foreach ($nodes as $node) {
            if (!$node instanceof DOMElement) {
                continue;
            }

            $label = Str::lower($this->cleanText($node->textContent));
            if (!str_contains($label, 'candidatar')) {
                continue;
            }

            $href = trim($node->getAttribute('href'));
            if (filter_var($href, FILTER_VALIDATE_URL) === false
                || !in_array(Str::lower((string) parse_url($href, PHP_URL_SCHEME)), ['http', 'https'], true)) {
                continue;
            }

            $host = Str::lower((string) parse_url($href, PHP_URL_HOST));
            if ($host !== 'www.empregos.com.br' && $host !== 'empregos.com.br') {
                return $href;
            }
        }

        return null;
    }

    private function normalizeWorkModel(string $value): string
    {
        $value = Str::lower($value);

        return match (true) {
            str_contains($value, 'híbrido'), str_contains($value, 'hibrido') => 'Híbrido',
            str_contains($value, 'remoto'), str_contains($value, 'home office') => 'Remoto',
            str_contains($value, 'presencial') => 'Presencial',
            default => '',
        };
    }

    private function absoluteUrl(string $href): ?string
    {
        $href = trim($href);
        if (str_starts_with($href, '/')) {
            return 'https://www.empregos.com.br' . $href;
        }

        if (filter_var($href, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $host = Str::lower((string) parse_url($href, PHP_URL_HOST));
        return in_array($host, ['empregos.com.br', 'www.empregos.com.br'], true) ? $href : null;
    }

    private function nodeText(DOMXPath $xpath, string $query): string
    {
        return $this->cleanText($xpath->query($query)?->item(0)?->textContent ?? '');
    }

    private function cleanText(string $text): string
    {
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $loaded = $document->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (!$loaded) {
            throw new RuntimeException('Não foi possível interpretar o HTML do Empregos.com.br.');
        }

        return new DOMXPath($document);
    }
}
