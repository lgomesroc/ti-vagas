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

class DigitroSource implements VacancySource
{
    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly string $companyName = 'Dígitro Tecnologia',
        private readonly string $listingUrl = 'https://digitro.com/trabalhe-conosco/',
        private readonly ?string $caBundle = null,
        private readonly int $maxJobs = 100,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'digitro-careers';
    }

    public function fetch(): iterable
    {
        $html = $this->getPage($this->listingUrl);
        $vacancies = [];
        $seen = [];

        foreach ($this->extractDetailUrls($html) as $detailUrl) {
            if (count($vacancies) >= $this->maxJobs) {
                break;
            }

            try {
                $vacancy = $this->extractVacancy($this->getPage($detailUrl), $detailUrl);
            } catch (Throwable $exception) {
                Log::warning('Dígitro: falha ao consultar página de oportunidade.', [
                    'url' => $detailUrl,
                    'error' => $exception->getMessage(),
                ]);
                continue;
            }

            if ($vacancy === null || isset($seen[$vacancy['external_id']])) {
                continue;
            }

            $seen[$vacancy['external_id']] = true;
            $vacancies[] = $vacancy;
        }

        Log::info('Dígitro: coleta concluída.', [
            'pages_consulted' => count($seen),
            'jobs_importable' => count($vacancies),
        ]);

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
            throw new RuntimeException('A página de carreiras da Dígitro retornou conteúdo vazio.');
        }

        return $html;
    }

    private function extractDetailUrls(string $html): array
    {
        $xpath = $this->xpath($html);
        $nodes = $xpath->query('//a[@href]');
        $urls = [];

        if ($nodes === false) {
            return [];
        }

        foreach ($nodes as $node) {
            if (!$node instanceof DOMElement) {
                continue;
            }

            $href = trim($node->getAttribute('href'));
            $absolute = $this->absoluteUrl($href);

            if (
                $absolute === null
                || !preg_match('~^https://digitro\.com/trabalhe-conosco/vagas/[a-z0-9-]+/?$~i', $absolute)
            ) {
                continue;
            }

            $urls[] = $absolute;
        }

        return array_values(array_unique($urls));
    }

    private function extractVacancy(string $html, string $url): ?array
    {
        $xpath = $this->xpath($html);
        $heading = $xpath->query('//h1')?->item(0);
        $title = $heading instanceof DOMElement ? $this->cleanText($heading->textContent) : '';

        if (
            $title === ''
            || preg_match('/banco de talentos|jovem aprendiz/i', $title)
        ) {
            return null;
        }

        $main = $xpath->query('//main')?->item(0) ?? $xpath->query('//body')?->item(0);
        $bodyText = $main instanceof DOMElement ? $this->cleanText($main->textContent) : '';

        if ($bodyText === '') {
            return null;
        }

        $publishedAt = $this->extractPublicationDate($bodyText);
        if ($publishedAt === null) {
            Log::warning('Dígitro: oportunidade sem data original verificável; importação bloqueada.', [
                'title' => $title,
                'url' => $url,
            ]);
            return null;
        }

        $description = $this->cleanDescription($main instanceof DOMElement
            ? ($main->ownerDocument?->saveHTML($main) ?: $bodyText)
            : $bodyText);

        if ($description === '') {
            return null;
        }

        $location = $this->extractLocation($bodyText);
        $workModel = $this->extractWorkModel($bodyText)
            ?? $this->locationFilter->classifyWorkModel($title, $location, $description);

        if (!$this->locationFilter->isEligibleForCollection(
            $location,
            $title,
            $description,
            $workModel
        )) {
            return null;
        }

        $slug = trim((string) parse_url($url, PHP_URL_PATH), '/');
        $slug = basename($slug);

        return [
            'title' => $title,
            'company' => $this->companyName,
            'description' => $description,
            'location' => $location !== '' ? $location : null,
            'work_model' => $workModel,
            'employment_type' => null,
            'salary' => null,
            // A página individual é a página oficial da vaga e contém o botão
            // que encaminha o candidato ao formulário da Senior HCM.
            'application_url' => $url,
            'external_id' => $this->name() . ':' . Str::slug($slug),
            'original_published_at' => $publishedAt,
        ];
    }

    private function extractPublicationDate(string $text): ?string
    {
        if (!preg_match('/Data\s+de\s+Publica[cç][aã]o\s*:\s*(\d{2}\/\d{2}\/\d{4})/iu', $text, $match)) {
            return null;
        }

        try {
            return CarbonImmutable::createFromFormat('!d/m/Y', $match[1], 'UTC')?->toIso8601String();
        } catch (Throwable) {
            return null;
        }
    }

    private function extractLocation(string $text): string
    {
        if (preg_match('/(?:em|na|no)\s+(?:bairro\s+[^,]+,\s*)?([A-ZÀ-Ý][\p{L} .-]+)\s*\/\s*([A-Z]{2})/u', $text, $match)) {
            return trim($match[1]) . ', ' . strtoupper($match[2]) . ', Brasil';
        }

        if (preg_match('/Florian[oó]polis\s*\/\s*SC/iu', $text)) {
            return 'Florianópolis, SC, Brasil';
        }

        return '';
    }

    private function extractWorkModel(string $text): ?string
    {
        $normalized = Str::ascii(mb_strtolower($text));

        if (preg_match('/\b(100%\s*)?presencial\b/', $normalized)) {
            return 'Presencial';
        }
        if (preg_match('/\b(100%\s*)?hibrido\b/', $normalized)) {
            return 'Híbrido';
        }
        if (preg_match('/\b(100%\s*)?remoto\b/', $normalized)) {
            return 'Remoto';
        }

        return null;
    }

    private function absoluteUrl(string $href): ?string
    {
        if ($href === '') {
            return null;
        }

        if (str_starts_with($href, '/')) {
            return 'https://digitro.com' . $href;
        }

        $host = parse_url($href, PHP_URL_HOST);
        return in_array($host, ['digitro.com', 'www.digitro.com'], true) && str_starts_with($href, 'https://')
            ? $href
            : null;
    }

    private function xpath(string $html): DOMXPath
    {
        $previous = libxml_use_internal_errors(true);
        $document = new DOMDocument();
        $document->loadHTML('<?xml encoding="UTF-8">' . $html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return new DOMXPath($document);
    }

    private function cleanText(string $value): string
    {
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', strip_tags($value)) ?? '');
    }

    private function cleanDescription(string $value): string
    {
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = preg_replace('/<\s*br\s*\/?\s*>|<\/\s*p\s*>|<\/\s*div\s*>|<\/\s*h[1-6]\s*>/i', "\n", $value);
        $value = preg_replace('/<\s*li\b[^>]*>/i', "\n- ", $value);
        $value = strip_tags($value);
        return trim(preg_replace('/\n{3,}/', "\n\n", preg_replace('/[ \t]+/', ' ', $value) ?? '') ?? '');
    }
}
