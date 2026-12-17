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

class EmpregareSource implements VacancySource
{
    private readonly VacancyLocationFilter $locationFilter;

    private const TECHNOLOGY_TERMS = [
        'ti', 'tecnologia', 'informatica', 'desenvolvedor', 'desenvolvedora',
        'developer', 'programador', 'programadora', 'software', 'sistemas',
        'suporte', 'infraestrutura', 'redes', 'devops', 'cloud', 'dados',
        'banco de dados', 'seguranca da informacao', 'qa', 'testes',
    ];

    private const EXCLUDED_TERMS = [
        'pleno', 'senior', 'sênior', 'staff', 'principal', 'lead',
        'gerente', 'coordenador', 'coordenadora', 'estagio', 'estágio',
        'estagiario', 'estagiária', 'trainee',
    ];

    public function __construct(
        private readonly string $companyKey,
        private readonly string $companyName,
        private readonly string $baseUrl,
        private readonly string $culture = 'pt-br',
        private readonly ?string $caBundle = null,
        private readonly int $maxPages = 20,
        private readonly int $pageSize = 50,
        private readonly int $maxJobs = 500,
        private readonly int $initialLookbackDays = 60,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'empregare:' . $this->companyKey;
    }

    public function fetch(): iterable
    {
        $client = Http::timeout(45)
            ->withOptions(['verify' => $this->caBundle ?: true])
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)',
                'Accept' => 'application/json,text/html',
            ]);

        $apiUrl = rtrim($this->baseUrl, '/') . '/api/' . $this->culture . '/vagas/buscar-novo';
        $vacancies = [];
        $seen = [];

        for ($page = 1; $page <= $this->maxPages; $page++) {
            $response = $client->get($apiUrl, [
                'Pagina' => $page,
                'ItensPagina' => $this->pageSize,
                'Ordenacao' => 0,
            ]);
            $response->throw();

            $payload = $response->json();
            $model = is_array($payload) ? ($payload['model'] ?? null) : null;
            $jobs = is_array($model) && is_array($model['dados'] ?? null) ? $model['dados'] : null;

            if (!is_array($jobs)) {
                throw new RuntimeException('A API pública da Empregare retornou um formato inesperado.');
            }

            if ($jobs === []) {
                break;
            }

            foreach ($jobs as $job) {
                if (!is_array($job)) {
                    continue;
                }

                $id = trim((string) ($job['id'] ?? ''));
                if ($id === '' || isset($seen[$id])) {
                    continue;
                }
                $seen[$id] = true;

                $title = $this->cleanText($job['titulo'] ?? '');
                if (!$this->isTechnologyRole($title)) {
                    continue;
                }

                $publishedAt = $this->normalizeDate($job['dataCadastro'] ?? $job['data'] ?? null);
                if ($publishedAt === null || CarbonImmutable::parse($publishedAt)->lt(
                    CarbonImmutable::now()->subDays($this->initialLookbackDays)
                )) {
                    continue;
                }

                try {
                    $vacancy = $this->fetchJobDetails($client, $job, $id, $title, $publishedAt);
                    if ($vacancy !== null) {
                        $vacancies[] = $vacancy;
                    }
                } catch (Throwable $exception) {
                    Log::warning('Falha ao consultar vaga Empregare.', [
                        'company' => $this->cleanText($job['empresa'] ?? '') ?: $this->companyName,
                        'job_id' => $id,
                        'error' => $exception->getMessage(),
                    ]);
                }

                if (count($vacancies) >= $this->maxJobs) {
                    return $vacancies;
                }
            }

            $totalPages = (int) ($model['totalPaginas'] ?? 0);
            if ($totalPages > 0 && $page >= $totalPages) {
                break;
            }
        }

        return $vacancies;
    }

    private function fetchJobDetails($client, array $job, string $id, string $listingTitle, string $publishedAt): ?array
    {
        $url = $this->resolveJobUrl($job['url'] ?? null, $id);
        $response = $client->get($url);
        $response->throw();

        $html = $response->body();
        if (trim($html) === '') {
            return null;
        }

        $details = $this->extractDetails($html);
        $title = $this->cleanText($details['title'] ?? $listingTitle);
        $description = $this->cleanDescription($details['description'] ?? '');
        if ($title === '' || $description === '') {
            return null;
        }

        $cities = $job['cidades'] ?? [];
        $location = is_array($cities) ? implode(' / ', array_map(fn ($city) => $this->cleanText($city), $cities)) : $this->cleanText($cities);
        $workModel = $this->normalizeWorkModel($job);
        if ($workModel === 'Remoto') {
            $location = 'Brasil';
        } elseif ($location !== '' && !Str::contains(Str::ascii(mb_strtolower($location)), ['brasil', 'brazil'])) {
            $location .= ', Brasil';
        }

        if (!$this->locationFilter->isEligibleForCollection($location, $title, $description, $workModel)) {
            return null;
        }

        $employment = $this->cleanText(
            $job['regime'] ?? $job['regimeTexto'] ?? $details['employment_type'] ?? ''
        );
        $salary = $this->cleanText($job['salario'] ?? '');

        return [
            'title' => $title,
            'company' => $this->companyName,
            'description' => $description,
            'location' => $location !== '' ? $location : null,
            'work_model' => $workModel,
            'employment_type' => $this->normalizeEmployment($employment),
            'salary' => $salary !== '' ? $salary : null,
            'application_url' => $url,
            'external_id' => $this->name() . ':' . $id,
            'original_published_at' => $publishedAt,
        ];
    }

    private function extractDetails(string $html): array
    {
        $previousState = libxml_use_internal_errors(true);

        try {
            $document = new \DOMDocument('1.0', 'UTF-8');
            $document->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR);
            $xpath = new \DOMXPath($document);

            $title = '';
            $titleNodes = $xpath->query('//main//h1 | //article//h1 | //h1');
            if ($titleNodes !== false && $titleNodes->length > 0) {
                $title = $this->cleanText($titleNodes->item(0)?->textContent ?? '');
            }

            $descriptionParts = [];
            $nodes = $xpath->query('//main//p | //main//li | //article//p | //article//li');
            if ($nodes === false || $nodes->length === 0) {
                $nodes = $xpath->query('//p | //li');
            }
            if ($nodes !== false) {
                foreach ($nodes as $node) {
                    $text = $this->cleanText($node->textContent);
                    if ($text !== '' && !in_array($text, $descriptionParts, true)) {
                        $descriptionParts[] = $text;
                    }
                }
            }

            $employment = '';
            $bodyText = $this->cleanText($document->textContent);
            if (preg_match('/\b(CLT|PJ|Tempor[aá]rio|Est[aá]gio|Integral|Meio período)\b/iu', $bodyText, $matches)) {
                $employment = $matches[1];
            }

            return [
                'title' => $title,
                'description' => implode("\n", $descriptionParts),
                'employment_type' => $employment,
            ];
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousState);
        }
    }

    private function resolveJobUrl(mixed $value, string $id): string
    {
        $value = is_string($value) ? trim($value) : '';
        $url = $value !== ''
            ? (str_starts_with($value, 'http') ? $value : rtrim($this->baseUrl, '/') . '/' . ltrim($value, '/'))
            : rtrim($this->baseUrl, '/') . '/' . $this->culture . '/v' . $id;

        $expectedHost = parse_url($this->baseUrl, PHP_URL_HOST);
        $actualHost = parse_url($url, PHP_URL_HOST);
        $allowedHosts = array_filter([$expectedHost, 'www.empregare.com']);
        if (!$expectedHost || !in_array($actualHost, $allowedHosts, true)) {
            throw new RuntimeException('A API Empregare retornou um link de candidatura fora do portal configurado.');
        }

        return $url;
    }

    private function normalizeWorkModel(array $job): ?string
    {
        $value = Str::ascii(mb_strtolower($this->cleanText($job['trabalhoRemotoTexto'] ?? '')));
        if (str_contains($value, 'remoto') || ($job['trabalhoRemoto'] ?? false) === true) {
            return 'Remoto';
        }
        if (str_contains($value, 'hibrido')) {
            return 'Híbrido';
        }
        if (str_contains($value, 'presencial')) {
            return 'Presencial';
        }

        return null;
    }

    private function isTechnologyRole(string $title): bool
    {
        $normalized = Str::ascii(mb_strtolower($title));
        foreach (self::EXCLUDED_TERMS as $term) {
            if (str_contains($normalized, Str::ascii(mb_strtolower($term)))) {
                return false;
            }
        }

        foreach (self::TECHNOLOGY_TERMS as $term) {
            if (str_contains($normalized, Str::ascii(mb_strtolower($term)))) {
                return true;
            }
        }

        return false;
    }

    private function normalizeDate(mixed $value): ?string
    {
        if (!is_string($value) && !is_numeric($value)) {
            return null;
        }

        try {
            return is_numeric($value)
                ? CarbonImmutable::createFromTimestamp((int) $value, 'UTC')->toIso8601String()
                : CarbonImmutable::parse((string) $value, 'UTC')->toIso8601String();
        } catch (Throwable) {
            return null;
        }
    }

    private function normalizeEmployment(string $value): ?string
    {
        $normalized = Str::ascii(mb_strtolower($value));
        return match (true) {
            str_contains($normalized, 'clt') || str_contains($normalized, 'integral') => 'Tempo integral',
            str_contains($normalized, 'pj') || str_contains($normalized, 'tempor') => 'Contrato',
            str_contains($normalized, 'estagio') => 'Estágio',
            str_contains($normalized, 'meio periodo') => 'Meio período',
            default => $value !== '' ? $value : null,
        };
    }

    private function cleanDescription(mixed $value): string
    {
        if (!is_string($value)) {
            return '';
        }

        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = preg_replace('/<\s*br\s*\/?\s*>|<\/\s*(p|div|h[1-6])\s*>/i', "\n", $value);
        $value = preg_replace('/<\s*li\b[^>]*>/i', "\n- ", $value);
        $value = strip_tags($value);

        return trim(preg_replace('/[ \t]+/u', ' ', $value) ?? '');
    }

    private function cleanText(mixed $value): string
    {
        if (!is_scalar($value)) {
            return '';
        }

        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
    }
}
