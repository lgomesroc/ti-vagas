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

/**
 * Coleta vagas publicadas no portal Journy e separa as contratantes
 * Onebrain e Outforce a partir dos dados de cada página individual.
 */
class JournySource implements VacancySource
{
    private const BASE_URL = 'https://www.journy.com.br/carreiras';

    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly array $companies,
        private readonly ?string $caBundle = null,
        private readonly int $maxPages = 10,
        private readonly int $maxJobs = 300,
        private readonly int $initialLookbackDays = 60,
        private readonly int $requestDelayMs = 150,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'journy';
    }

    public function fetch(): iterable
    {
        try {
            $firstPage = $this->get(self::BASE_URL);
        } catch (Throwable $exception) {
            Log::warning('Journy: falha ao consultar a página de carreiras.', [
                'message' => $exception->getMessage(),
            ]);

            return [];
        }

        $listingPages = [self::BASE_URL => $firstPage];

        foreach ($this->paginationUrls($firstPage) as $url) {
            if (count($listingPages) >= max(1, $this->maxPages)) {
                break;
            }

            try {
                $listingPages[$url] = $this->get($url);
            } catch (Throwable $exception) {
                Log::warning('Journy: falha ao consultar página da listagem.', [
                    'url' => $url,
                    'message' => $exception->getMessage(),
                ]);
            }

            $this->delay();
        }

        $detailUrls = [];

        foreach ($listingPages as $html) {
            foreach ($this->detailUrls($html) as $url) {
                $detailUrls[$url] = true;
            }
        }

        $vacancies = [];
        $seen = [];

        $cutoff = CarbonImmutable::now('UTC')
            ->subDays(max(1, $this->initialLookbackDays))
            ->startOfDay();

        foreach (array_slice(array_keys($detailUrls), 0, max(1, $this->maxJobs)) as $url) {
            try {
                $html = $this->get($url);
                $vacancy = $this->parseDetail($html, $url);

                if ($vacancy === null) {
                    continue;
                }

                $companyKey = $vacancy['company_key'];
                $company = $this->companies[$companyKey] ?? null;

                if (!is_array($company)) {
                    continue;
                }

                $publishedAt = CarbonImmutable::parse($vacancy['published_at'], 'UTC');

                if ($publishedAt->lt($cutoff)) {
                    continue;
                }

                $workModel = $this->locationFilter->classifyWorkModel(
                    $vacancy['title'],
                    $vacancy['location'],
                    $vacancy['description']
                );

                if (!$this->locationFilter->isEligibleForCollection(
                    $vacancy['location'],
                    $vacancy['title'],
                    $vacancy['description'],
                    $workModel
                )) {
                    continue;
                }

                $externalId = 'journy:' . $companyKey . ':' . $vacancy['id'];

                if (isset($seen[$externalId])) {
                    continue;
                }

                $seen[$externalId] = true;

                $vacancies[] = [
                    'title' => $vacancy['title'],
                    'company' => $company['name'],
                    'description' => $vacancy['description'],
                    'location' => $vacancy['location'] !== ''
                        ? $vacancy['location']
                        : null,
                    'work_model' => $workModel,
                    'employment_type' => $vacancy['employment_type'],
                    'salary' => $vacancy['salary'],
                    'application_url' => $url,
                    'external_id' => $externalId,
                    'original_published_at' => $publishedAt->toIso8601String(),
                ];
            } catch (Throwable $exception) {
                Log::warning('Journy: falha ao processar detalhe de vaga.', [
                    'url' => $url,
                    'message' => $exception->getMessage(),
                ]);
            }

            $this->delay();
        }

        return $vacancies;
    }

    private function get(string $url): string
    {
        $response = Http::timeout(45)
            ->withOptions(['verify' => $this->caBundle ?: true])
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)',
                'Accept' => 'text/html,application/xhtml+xml,application/ld+json',
            ])
            ->get($url);

        $response->throw();

        $body = $response->body();

        if (trim($body) === '') {
            throw new RuntimeException('O Journy retornou conteúdo vazio.');
        }

        return $body;
    }

    private function paginationUrls(string $html): array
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
            $label = $this->cleanText($node->textContent);

            if (
                $href === ''
                || !preg_match(
                    '/(?:page|pagina|pág(?:ina)?)\s*[=\/]?\s*\d+|[?&]page=\d+/iu',
                    $href . ' ' . $label
                )
            ) {
                continue;
            }

            $url = $this->absoluteUrl($href, self::BASE_URL);

            if (
                $url !== self::BASE_URL
                && str_starts_with($url, self::BASE_URL)
            ) {
                $urls[] = $url;
            }
        }

        return array_values(array_unique($urls));
    }

    private function detailUrls(string $html): array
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

            if (!preg_match(
                '~/carreiras/([0-9a-f]{8}-[0-9a-f-]{27,})/?(?:[?#].*)?$~i',
                $href
            )) {
                continue;
            }

            $url = $this->absoluteUrl($href, self::BASE_URL);

            if (parse_url($url, PHP_URL_HOST) === 'www.journy.com.br') {
                $urls[] = rtrim($url, '/');
            }
        }

        return array_values(array_unique($urls));
    }

    private function parseDetail(string $html, string $url): ?array
    {
        $xpath = $this->xpath($html);

        $titleNode = $xpath->query('//h1')?->item(0);
        $title = $this->cleanText($titleNode?->textContent ?? '');

        if ($title === '') {
            return null;
        }

        $bodyNode = $xpath->query('//main')?->item(0)
            ?? $xpath->query('//body')?->item(0);

        $bodyText = $this->cleanText($bodyNode?->textContent ?? '');

        $description = $this->cleanDescription(
            $bodyNode instanceof DOMElement
                ? ($bodyNode->ownerDocument?->saveHTML($bodyNode) ?: $bodyText)
                : $bodyText
        );

        if (mb_strlen($description) < 80) {
            return null;
        }

        $companyKey = $this->identifyCompany($bodyText, $html);

        if ($companyKey === null) {
            return null;
        }

        $publishedAt = $this->publicationDate($xpath, $bodyText, $html);

        if ($publishedAt === null) {
            Log::warning(
                'Journy: vaga sem data original de publicação verificável; oportunidade ignorada.',
                [
                    'url' => $url,
                    'title' => $title,
                ]
            );

            return null;
        }

        $location = '';

        if (preg_match(
            '/\b(?:Local|Localização)\s*[:\-]?\s*(Remoto|Híbrido|Presencial|[^\n]{3,100})/iu',
            $bodyText,
            $match
        )) {
            $location = trim($match[1]);
        }

        $employmentType = null;

        if (preg_match(
            '/\b(CLT|PJ|Temporário|Estágio|Cooperado)\b/iu',
            $bodyText,
            $match
        )) {
            $employmentType = match (Str::upper($match[1])) {
                'CLT' => 'Tempo integral',
                'PJ' => 'Pessoa jurídica',
                default => $this->cleanText($match[1]),
            };
        }

        $salary = null;

        if (preg_match(
            '/R\$\s*[\d.]+(?:,\d{2})?(?:\s*(?:a|-)\s*R\$?\s*[\d.]+(?:,\d{2})?)?/iu',
            $bodyText,
            $match
        )) {
            $salary = trim($match[0]);
        }

        $id = basename(rtrim(
            (string) parse_url($url, PHP_URL_PATH),
            '/'
        ));

        return [
            'id' => $id,
            'title' => $title,
            'company_key' => $companyKey,
            'description' => $description,
            'location' => $location,
            'employment_type' => $employmentType,
            'salary' => $salary,
            'published_at' => $publishedAt,
        ];
    }

    private function identifyCompany(string $text, string $html): ?string
    {
        $normalized = Str::ascii(mb_strtolower($text));

        if (preg_match(
            '/sobre a contratante\s+(?:a\s+)?onebrain|\bonebrain atua\b|\bonebrain e especializada\b/i',
            $normalized
        )) {
            return 'onebrain';
        }

        if (preg_match(
            '/sobre a contratante\s+(?:a\s+)?outforce|\boutforce e especializada\b|\boutforce conecta\b/i',
            $normalized
        )) {
            return 'outforce';
        }

        if (preg_match(
            '/alt=["\'][^"\']*(?:onebrain solucoes|onebrain)[^"\']*["\']/i',
            $html
        )) {
            return 'onebrain';
        }

        if (preg_match('/alt=["\'][^"\']*outforce[^"\']*["\']/i', $html)) {
            return 'outforce';
        }

        return null;
    }

    private function publicationDate(
        DOMXPath $xpath,
        string $bodyText,
        string $html
    ): ?string {
        $candidates = [];

        // Generic page/article timestamps may change without the vacancy being reposted.
        foreach ([
            '//meta[@itemprop="datePosted"]/@content',
            '//meta[@name="datePosted"]/@content',
            '//time[@itemprop="datePosted"]/@datetime',
            '//*[@itemprop="datePosted"]/@content',
        ] as $query) {
            $nodes = $xpath->query($query);

            if ($nodes !== false) {
                foreach ($nodes as $node) {
                    $candidates[] = trim((string) $node->nodeValue);
                }
            }
        }

        $scripts = $xpath->query(
            '//script[contains(translate(@type, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz"), "ld+json")]'
        );

        if ($scripts !== false) {
            foreach ($scripts as $script) {
                $data = json_decode($script->textContent ?? '', true);

                if (is_array($data)) {
                    $this->findDates($data, $candidates);
                }
            }
        }

        if (preg_match_all(
            '/(?:vaga\s+publicad[oa]|publica[çc][ãa]o\s+da\s+vaga)\s*(?:em|:)\s*(\d{1,2}[\/.-]\d{1,2}[\/.-]\d{2,4}|\d{4}-\d{2}-\d{2})/iu',
            $bodyText,
            $matches
        )) {
            foreach ($matches[1] as $date) {
                $candidates[] = $date;
            }
        }

        foreach ($candidates as $candidate) {
            if ($candidate === '') {
                continue;
            }

            try {
                if (preg_match(
                    '/^\d{1,2}[\/.-]\d{1,2}[\/.-]\d{2,4}$/',
                    $candidate
                )) {
                    $candidate = str_replace(['.', '-'], '/', $candidate);

                    $parsed = CarbonImmutable::createFromFormat(
                        '!d/m/Y',
                        $candidate,
                        'UTC'
                    ) ?: CarbonImmutable::createFromFormat(
                        '!d/m/y',
                        $candidate,
                        'UTC'
                    );

                    if ($parsed !== false) {
                        return $parsed->toIso8601String();
                    }

                    continue;
                }

                return CarbonImmutable::parse(
                    $candidate,
                    'UTC'
                )->toIso8601String();
            } catch (Throwable) {
                continue;
            }
        }

        return null;
    }

    private function findDates(array $data, array &$dates): void
    {
        foreach ($data as $key => $value) {
            if ($key === 'datePosted' && is_string($value)) {
                $dates[] = $value;
            } elseif (is_array($value)) {
                $this->findDates($value, $dates);
            }
        }
    }

    private function xpath(string $html): DOMXPath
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
            throw new RuntimeException(
                'Não foi possível interpretar o HTML do Journy.'
            );
        }

        return new DOMXPath($document);
    }

    private function absoluteUrl(string $url, string $base): string
    {
        if (preg_match('~^https?://~i', $url)) {
            return $url;
        }

        $parts = parse_url($base);

        if (
            !is_array($parts)
            || empty($parts['scheme'])
            || empty($parts['host'])
        ) {
            return $base;
        }

        $origin = $parts['scheme'] . '://' . $parts['host'];

        if (str_starts_with($url, '//')) {
            return $parts['scheme'] . ':' . $url;
        }

        if (str_starts_with($url, '/')) {
            return $origin . $url;
        }

        $basePath = $parts['path'] ?? '/';

        return $origin . rtrim(dirname($basePath), '/') . '/' . $url;
    }

    private function cleanText(string $value): string
    {
        return trim(
            preg_replace(
                '/\s+/u',
                ' ',
                html_entity_decode(
                    $value,
                    ENT_QUOTES | ENT_HTML5,
                    'UTF-8'
                )
            ) ?? ''
        );
    }

    private function cleanDescription(string $html): string
    {
        $html = preg_replace(
            '/<(script|style|noscript)\b[^>]*>.*?<\/\1>/isu',
            ' ',
            $html
        ) ?? $html;

        return $this->cleanText(
            strip_tags(
                str_replace(
                    ['</p>', '</li>', '<br', '</div>'],
                    "\n",
                    $html
                )
            )
        );
    }

    private function delay(): void
    {
        if ($this->requestDelayMs > 0) {
            usleep($this->requestDelayMs * 1000);
        }
    }
}
