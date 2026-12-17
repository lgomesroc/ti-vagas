<?php

namespace App\Sources;

use App\Contracts\VacancySource;
use App\Services\VacancyLocationFilter;
use Carbon\CarbonImmutable;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class NovadataSource implements VacancySource
{
    private const DEFAULT_BASE_URL = 'https://conecta.novadata.com.br';
    private const DEFAULT_LISTING_URL = 'https://conecta.novadata.com.br/';

    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly string $listingUrl = self::DEFAULT_LISTING_URL,
        private readonly string $baseUrl = self::DEFAULT_BASE_URL,
        private readonly ?string $caBundle = null,
        private readonly int $maxJobs = 200,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'novadata-conecta';
    }

    public function fetch(): iterable
    {
        $listingHtml = $this->getPage($this->listingUrl);
        $jobs = $this->parseListing($listingHtml);
        $vacancies = [];

        foreach (array_slice($jobs, 0, max(1, $this->maxJobs)) as $job) {
            $detailHtml = $this->getPage($job['url']);
            $detail = $this->parseDetail($detailHtml);

            if ($detail['title'] === '' || $detail['description'] === '') {
                continue;
            }

            $metadataText = $job['card_text'] . ' ' . $detail['text'];
            $workModel = $this->normalizeWorkModel($metadataText);
            $location = $workModel === 'Remoto'
                ? 'Brasil (remoto)'
                : ($this->extractLocation($detail['text']) ?: 'Brasil');

            if (!$this->locationFilter->isEligibleForCollection(
                $location,
                $detail['title'],
                $detail['description'],
                $workModel
            )) {
                continue;
            }

            $vacancies[] = [
                'title' => $detail['title'],
                'company' => 'Novadata',
                'description' => $detail['description'],
                'location' => $location,
                'work_model' => $workModel,
                'employment_type' => $this->normalizeEmploymentType($metadataText),
                'salary' => $this->extractSalary($metadataText),
                'application_url' => $detail['application_url'] ?: $job['url'],
                'source_url' => $job['url'],
                'external_id' => $this->name() . ':' . $job['slug'],
                'original_published_at' => $job['published_at'],
            ];
        }

        return $vacancies;
    }

    private function getPage(string $url): string
    {
        $response = Http::timeout(45)
            ->withOptions(['verify' => $this->caBundle ?: true])
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)',
                'Accept' => 'text/html,application/xhtml+xml',
            ])
            ->get($url);

        $response->throw();
        $html = $response->body();

        if (trim($html) === '') {
            throw new RuntimeException('O portal Conecta da Novadata retornou conteúdo vazio.');
        }

        return $html;
    }

    private function parseListing(string $html): array
    {
        $xpath = $this->xpath($html);
        $links = $xpath->query('//a[@href]');

        if ($links === false) {
            return [];
        }

        $jobs = [];

        foreach ($links as $link) {
            if (!$link instanceof DOMElement) {
                continue;
            }

            $url = $this->absoluteUrl(trim($link->getAttribute('href')));
            if ($url === null) {
                continue;
            }

            $host = strtolower((string) parse_url($url, PHP_URL_HOST));
            $expectedHost = strtolower((string) parse_url($this->baseUrl, PHP_URL_HOST));

            if ($host !== $expectedHost) {
                continue;
            }

            $path = rtrim((string) parse_url($url, PHP_URL_PATH), '/');
            if (!preg_match('~^/vagas/([a-z0-9][a-z0-9-]*)$~i', $path, $matches)) {
                continue;
            }

            $cardText = $this->findCardText($link);
            if ($cardText === '' || $this->isUnavailable($cardText)) {
                continue;
            }

            $publishedAt = $this->normalizePublishedAt($cardText);
            if ($publishedAt === null) {
                continue;
            }

            $slug = strtolower($matches[1]);
            $jobs[$slug] = [
                'slug' => $slug,
                'url' => $url,
                'card_text' => $cardText,
                'published_at' => $publishedAt,
            ];
        }

        return array_values($jobs);
    }

    private function findCardText(DOMElement $link): string
    {
        $current = $link;

        for ($depth = 0; $depth < 8; $depth++) {
            $parent = $current->parentNode;

            if (!$parent instanceof DOMElement) {
                break;
            }

            $text = $this->cleanText($parent->textContent);

            if ($this->containsPublicationLabel($text)) {
                return $text;
            }

            if (mb_strlen($text) > 6000) {
                break;
            }

            $current = $parent;
        }

        return '';
    }

    private function containsPublicationLabel(string $text): bool
    {
        return preg_match('/publicad[oa]\s+em\s*:/iu', $text) === 1;
    }

    private function isUnavailable(string $text): bool
    {
        return preg_match(
            '/(?:candidatura|inscri[cç][aã]o)\s+(?:encerrada|fechada|finalizada)|vagas?\s+(?:encerradas|fechadas)|processo seletivo encerrado/iu',
            $text
        ) === 1;
    }

    private function normalizePublishedAt(string $cardText): ?string
    {
        $now = CarbonImmutable::now('UTC');
        $day = null;
        $month = null;
        $year = null;

        if (preg_match(
            '/publicad[oa]\s+em\s*:?\s*(\d{1,2})\s+([[:alpha:].]+)(?:\s+(\d{4}))?/iu',
            $cardText,
            $matches
        ) === 1) {
            $day = (int) $matches[1];
            $monthName = Str::ascii(mb_strtolower(rtrim($matches[2], '.')));
            $year = isset($matches[3]) && $matches[3] !== ''
                ? (int) $matches[3]
                : null;

            $months = [
                'jan' => 1, 'janeiro' => 1, 'january' => 1,
                'fev' => 2, 'fevereiro' => 2, 'feb' => 2, 'february' => 2,
                'mar' => 3, 'marco' => 3, 'march' => 3,
                'abr' => 4, 'abril' => 4, 'apr' => 4, 'april' => 4,
                'mai' => 5, 'maio' => 5, 'may' => 5,
                'jun' => 6, 'junho' => 6, 'june' => 6,
                'jul' => 7, 'julho' => 7, 'july' => 7,
                'ago' => 8, 'agosto' => 8, 'aug' => 8, 'august' => 8,
                'set' => 9, 'setembro' => 9, 'sep' => 9, 'sept' => 9, 'september' => 9,
                'out' => 10, 'outubro' => 10, 'oct' => 10, 'october' => 10,
                'nov' => 11, 'novembro' => 11, 'november' => 11,
                'dez' => 12, 'dezembro' => 12, 'dec' => 12, 'december' => 12,
            ];

            $month = $months[$monthName] ?? null;
        } elseif (preg_match(
            '/publicad[oa]\s+em\s*:?\s*(\d{1,2})[\/.-](\d{1,2})[\/.-](\d{4})/iu',
            $cardText,
            $matches
        ) === 1) {
            $day = (int) $matches[1];
            $month = (int) $matches[2];
            $year = (int) $matches[3];
        }

        if ($day === null || $month === null || $month < 1 || $month > 12) {
            return null;
        }

        $hasExplicitYear = $year !== null;
        $year ??= $now->year;

        try {
            $publishedAt = CarbonImmutable::createFromFormat(
                '!d/m/Y',
                sprintf('%02d/%02d/%04d', $day, $month, $year),
                'UTC'
            );
        } catch (\Throwable) {
            return null;
        }

        if ($publishedAt === false) {
            return null;
        }

        // A listagem omite o ano. Quando a data ainda não chegou neste ano,
        // ela pertence ao ano anterior (ex.: 29 Dez em uma coleta de janeiro).
        if (!$hasExplicitYear && $publishedAt->isAfter($now)) {
            $publishedAt = $publishedAt->subYear();
        }

        if (
            $publishedAt->isFuture()
            || $publishedAt->lt($now->subDays(60)->startOfDay())
        ) {
            return null;
        }

        return $publishedAt->startOfDay()->toIso8601String();
    }

    private function parseDetail(string $html): array
    {
        $document = $this->document($html);
        $xpath = new DOMXPath($document);

        $headingNodes = $xpath->query('//main//h1 | //h1');
        $heading = $headingNodes !== false ? $headingNodes->item(0) : null;
        $title = $this->cleanText($heading?->textContent ?? '');

        $mainNodes = $xpath->query('//main');
        $contentNode = $mainNodes !== false ? $mainNodes->item(0) : null;

        if ($contentNode === null) {
            $bodyNodes = $xpath->query('//body');
            $contentNode = $bodyNodes !== false ? $bodyNodes->item(0) : null;
        }

        $descriptionHtml = '';
        if ($contentNode !== null) {
            foreach ($contentNode->childNodes as $child) {
                $descriptionHtml .= $document->saveHTML($child);
            }
        }

        $description = $this->cleanDescription($descriptionHtml);
        $bodyNodes = $xpath->query('//body');
        $body = $bodyNodes !== false ? $bodyNodes->item(0) : null;
        $text = $this->cleanText($body?->textContent ?? $document->textContent);

        return [
            'title' => $title,
            'description' => $description,
            'text' => $text,
            'application_url' => $this->extractApplicationUrl($xpath),
        ];
    }

    private function extractApplicationUrl(DOMXPath $xpath): string
    {
        $links = $xpath->query('//a[@href]');

        if ($links === false) {
            return '';
        }

        foreach ($links as $link) {
            if (!$link instanceof DOMElement) {
                continue;
            }

            $label = $this->cleanText($link->textContent);
            if (!preg_match('/candidatar|candidate|apply|inscrever/iu', $label)) {
                continue;
            }

            $url = $this->absoluteUrl(trim($link->getAttribute('href')));
            if ($url !== null && filter_var($url, FILTER_VALIDATE_URL) !== false) {
                return $url;
            }
        }

        return '';
    }

    private function normalizeWorkModel(string $text): ?string
    {
        $normalized = Str::ascii(mb_strtolower($text));

        return match (true) {
            preg_match('/\b(hibrido|hybrid)\b/', $normalized) === 1 => 'Híbrido',
            preg_match('/\b(presencial|on-site|onsite)\b/', $normalized) === 1 => 'Presencial',
            preg_match('/\b(home office|remoto|remote)\b/', $normalized) === 1 => 'Remoto',
            default => null,
        };
    }

    private function normalizeEmploymentType(string $text): ?string
    {
        $normalized = Str::ascii(mb_strtolower($text));

        return match (true) {
            preg_match('/\bclt\b/', $normalized) === 1 => 'CLT',
            preg_match('/\bpj\b/', $normalized) === 1 => 'PJ',
            preg_match('/\b(estagio|estagiario|internship)\b/', $normalized) === 1 => 'Estágio',
            preg_match('/\b(freelancer|freela)\b/', $normalized) === 1 => 'Freelancer',
            preg_match('/\b(temporario|temporaria)\b/', $normalized) === 1 => 'Temporário',
            default => null,
        };
    }

    private function extractLocation(string $text): string
    {
        if (preg_match(
            '/(?:localiza[cç][aã]o|local de trabalho|cidade)\s*[:\-]\s*([^|]{2,80}?)(?=\s+(?:presencial|home office|h[ií]brido|remoto|clt|pj)\b|$)/iu',
            $text,
            $matches
        ) === 1) {
            return trim($matches[1]);
        }

        return '';
    }

    private function extractSalary(string $text): ?string
    {
        if (preg_match('/R\$\s*[\d.,]+(?:\s*(?:a|até|[-–])\s*R?\$\s*[\d.,]+)?/iu', $text, $matches) === 1) {
            return trim($matches[0]);
        }

        return null;
    }

    private function cleanDescription(string $html): string
    {
        $html = preg_replace('~<(script|style)\b[^>]*>.*?</\1>~is', ' ', $html) ?? $html;
        $html = preg_replace('~</(p|div|li|br|h[1-6])\s*>~i', "\n", $html) ?? $html;
        $html = preg_replace('~<li\b[^>]*>~i', "\n- ", $html) ?? $html;
        $text = strip_tags($html);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[ \t]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/ *\n */u', "\n", $text) ?? $text;
        $text = preg_replace('/\n{3,}/u', "\n\n", $text) ?? $text;

        return trim($text);
    }

    private function cleanText(string $text): string
    {
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    }

    private function absoluteUrl(string $url): ?string
    {
        if ($url === '' || str_starts_with($url, '#') || str_starts_with($url, 'javascript:')) {
            return null;
        }

        if (preg_match('~^https?://~i', $url) === 1) {
            return $url;
        }

        $parts = parse_url($this->baseUrl);
        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return null;
        }

        $origin = $parts['scheme'] . '://' . $parts['host'];

        if (str_starts_with($url, '//')) {
            return $parts['scheme'] . ':' . $url;
        }

        if (str_starts_with($url, '/')) {
            return $origin . $url;
        }

        return $origin . '/' . ltrim($url, '/');
    }

    private function document(string $html): DOMDocument
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $loaded = $document->loadHTML(
            '<?xml encoding="UTF-8">' . $html,
            LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (!$loaded) {
            throw new RuntimeException('Não foi possível interpretar o HTML do portal Conecta.');
        }

        return $document;
    }

    private function xpath(string $html): DOMXPath
    {
        return new DOMXPath($this->document($html));
    }
}
