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

class InfoJobsSource implements VacancySource
{
    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly ?string $caBundle = null,
        private readonly int $maxPages = 5,
        private readonly int $maxJobs = 150,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'infojobs';
    }

    public function fetch(): iterable
    {
        $vacancies = [];
        $seen = [];

        for ($page = 1; $page <= $this->maxPages && count($vacancies) < $this->maxJobs; $page++) {
            $url = 'https://www.infojobs.com.br/vagas-de-ti.aspx';
            if ($page > 1) {
                $url .= '?Page=' . $page;
            }

            try {
                $xpath = $this->xpath($this->get($url));
            } catch (Throwable $exception) {
                Log::warning('InfoJobs: falha ao consultar a listagem de TI.', [
                    'page' => $page,
                    'error' => $exception->getMessage(),
                ]);
                break;
            }

            $links = $xpath->query('//a[contains(@href, "/vaga-de-") and contains(@href, "__") and contains(@href, ".aspx")]');
            if ($links === false || $links->length === 0) {
                break;
            }

            $pageCount = 0;
            foreach ($links as $link) {
                if (!$link instanceof DOMElement || count($vacancies) >= $this->maxJobs) {
                    continue;
                }

                $url = $this->absoluteUrl($link->getAttribute('href'));
                if ($url === null || isset($seen[$url])) {
                    continue;
                }

                $seen[$url] = true;
                $vacancy = $this->parseCard($xpath, $link, $url);
                if ($vacancy !== null) {
                    $vacancies[] = $vacancy;
                    $pageCount++;
                }
            }

            if ($pageCount === 0) {
                break;
            }
        }

        return $vacancies;
    }

    private function get(string $url): string
    {
        $response = Http::timeout(40)
            ->withOptions(['verify' => $this->caBundle ?: true])
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0; +https://github.com/lgomesroc/ti-vagas)',
                'Accept' => 'text/html,application/xhtml+xml',
            ])
            ->get($url);

        $response->throw();
        $html = $response->body();
        if (trim($html) === '') {
            throw new RuntimeException('InfoJobs retornou conteúdo vazio.');
        }

        return $html;
    }

    private function parseCard(DOMXPath $xpath, DOMElement $titleLink, string $url): ?array
    {
        $id = $this->externalId($url);
        $title = $this->cleanText($titleLink->textContent);
        if ($id === null || $title === '') {
            return null;
        }

        $card = $this->cardContainer($titleLink);
        $cardHtml = $card !== null ? $card->ownerDocument?->saveHTML($card) : '';
        $cardText = $this->htmlText((string) $cardHtml);
        if ($cardText === '') {
            $cardText = $title;
        }

        $company = $this->companyFromCard($xpath, $card, $titleLink);
        $publishedAt = $this->publicationDate($cardText);
        if ($publishedAt === null) {
            Log::debug('InfoJobs: vaga sem data verificável na listagem; ignorada.', [
                'title' => $title,
                'url' => $url,
            ]);
            return null;
        }

        $location = $this->locationFromCard($cardText, $card);
        $workModel = $this->workModel($cardText);
        if (!$this->locationFilter->isEligibleForCollection(
            $location,
            $title,
            $cardText,
            $workModel
        )) {
            return null;
        }

        $salary = null;
        if (preg_match('/R\$\s?[\d.]+(?:,\d{2})?(?:\s+a\s+R\$?\s?[\d.]+(?:,\d{2})?)?/u', $cardText, $match)) {
            $salary = trim($match[0]);
        }

        return [
            'title' => $title,
            'company' => $company,
            'description' => $cardText,
            'location' => $location !== '' ? $location : null,
            'work_model' => $workModel,
            'employment_type' => null,
            'salary' => $salary,
            'application_url' => $url,
            'external_id' => $this->name() . ':' . $id,
            'original_published_at' => $publishedAt,
        ];
    }

    private function cardContainer(DOMElement $link): ?DOMElement
    {
        $node = $link;
        for ($level = 0; $level < 7 && $node->parentNode instanceof DOMElement; $level++) {
            $node = $node->parentNode;
            $text = $this->cleanText($node->textContent);
            if ($level >= 1 && mb_strlen($text) >= mb_strlen($this->cleanText($link->textContent)) + 12) {
                return $node;
            }
        }

        return $node;
    }

    private function companyFromCard(DOMXPath $xpath, ?DOMElement $card, DOMElement $titleLink): string
    {
        if ($card !== null) {
            $links = $xpath->query('.//a[@href]', $card);
            if ($links !== false) {
                foreach ($links as $link) {
                    if (!$link instanceof DOMElement || $link->getAttribute('href') === $titleLink->getAttribute('href')) {
                        continue;
                    }

                    $name = $this->cleanText($link->textContent);
                    if ($name !== '' && mb_strlen($name) < 100) {
                        return $name;
                    }
                }
            }
        }

        return 'Empresa confidencial';
    }

    private function publicationDate(string $text): ?string
    {
        if (preg_match('/\bHoje\b/iu', $text)) {
            return CarbonImmutable::now('America/Sao_Paulo')->startOfDay()->utc()->toIso8601String();
        }
        if (preg_match('/\bOntem\b/iu', $text)) {
            return CarbonImmutable::now('America/Sao_Paulo')->subDay()->startOfDay()->utc()->toIso8601String();
        }

        $months = [
            'jan' => 1, 'fev' => 2, 'mar' => 3, 'abr' => 4, 'mai' => 5, 'jun' => 6,
            'jul' => 7, 'ago' => 8, 'set' => 9, 'out' => 10, 'nov' => 11, 'dez' => 12,
        ];

        if (preg_match('/\b(\d{1,2})\s+(jan|fev|mar|abr|mai|jun|jul|ago|set|out|nov|dez)\b/iu', $text, $match)) {
            $now = CarbonImmutable::now('America/Sao_Paulo');
            $month = $months[Str::lower($match[2])] ?? null;
            if ($month === null) {
                return null;
            }

            $year = $now->year;
            if ($month > $now->month) {
                $year--;
            }

            try {
                return CarbonImmutable::create($year, $month, (int) $match[1], 0, 0, 0, 'America/Sao_Paulo')
                    ->utc()->toIso8601String();
            } catch (Throwable) {
                return null;
            }
        }

        return null;
    }

    private function locationFromCard(string $text, ?DOMElement $card = null): string
    {
        // A localização aparece em um elemento próprio no cartão. Priorize
        // esse campo para não misturar título, data e nome da empresa.
        if ($card !== null) {
            $nodes = $card->getElementsByTagName('*');
            foreach ($nodes as $node) {
                $value = $this->cleanText($node->textContent);
                if (preg_match('/^[\p{Lu}][\p{L} .\'-]{1,55}\s-\s[A-Z]{2}$/u', $value) === 1) {
                    return $value;
                }
                if (preg_match('/^(Remoto|Todo Brasil|Brasil)$/iu', $value) === 1) {
                    return Str::title($value);
                }
            }
        }

        // Fallback para marcação sem um elemento isolado para a localidade.
        if (preg_match('/\b(Remoto|Todo Brasil|Brasil)\b/iu', $text, $match)) {
            return Str::title($match[1]);
        }

        if (preg_match_all('/(?=([\p{Lu}][\p{L}]+(?:\s+(?:de|da|do|das|dos|e)\s+[\p{Lu}][\p{L}]+|\s+[\p{Lu}][\p{L}]+){0,4}\s-\s[A-Z]{2})))/u', $text, $matches)
            && $matches[1] !== []) {
            usort($matches[1], static fn (string $a, string $b): int => mb_strlen($b) <=> mb_strlen($a));
            return trim($matches[1][0]);
        }

        return '';
    }

    private function workModel(string $text): ?string
    {
        return match (true) {
            preg_match('/\b(híbrido|hibrido)\b/iu', $text) === 1 => 'Híbrido',
            preg_match('/\b(home office|remoto)\b/iu', $text) === 1 => 'Remoto',
            preg_match('/\bpresencial\b/iu', $text) === 1 => 'Presencial',
            default => null,
        };
    }

    private function externalId(string $url): ?string
    {
        return preg_match('/__(\d+)\.aspx(?:$|\?)/i', $url, $match) === 1 ? $match[1] : null;
    }

    private function absoluteUrl(string $href): ?string
    {
        $href = trim($href);
        if (str_starts_with($href, '/')) {
            $href = 'https://www.infojobs.com.br' . $href;
        }

        if (filter_var($href, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $host = Str::lower((string) parse_url($href, PHP_URL_HOST));
        return in_array($host, ['www.infojobs.com.br', 'infojobs.com.br'], true) ? $href : null;
    }

    private function htmlText(string $html): string
    {
        $html = preg_replace('/<\s*br\s*\/?\s*>|<\/\s*(p|div|li|h[1-6])\s*>/i', "\n", $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    }

    private function cleanText(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $loaded = $document->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (!$loaded) {
            throw new RuntimeException('Não foi possível interpretar o HTML do InfoJobs.');
        }

        return new DOMXPath($document);
    }
}
