<?php

namespace App\Sources;

use App\Contracts\VacancySource;
use App\Services\VacancyLocationFilter;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class IziRhSource implements VacancySource
{
    private const DEFAULT_API_URL = 'https://izi-api.izirh.io/api/sertec-ms-candidates';
    private const DEFAULT_CAREER_URL = 'https://embraer.izirh.io/';

    public function __construct(
        private readonly string $companyId,
        private readonly string $subdomain,
        private readonly string $companyName = 'Embraer',
        private readonly string $apiUrl = self::DEFAULT_API_URL,
        private readonly string $careerUrl = self::DEFAULT_CAREER_URL,
        private readonly ?string $caBundle = null,
        private readonly int $maxJobs = 1000,
        private readonly int $pageSize = 20,
        private readonly ?VacancyLocationFilter $locationFilter = null,
    ) {
    }

    public function name(): string
    {
        return 'izirh-embraer';
    }

    public function fetch(): iterable
    {
        $vacancies = [];
        $offset = 0;
        $total = null;

        while (count($vacancies) < $this->maxJobs) {
            $limit = min($this->pageSize, $this->maxJobs - count($vacancies));

            $response = Http::acceptJson()
                ->asJson()
                ->timeout(45)
                ->withOptions([
                    'verify' => $this->caBundle ?: true,
                ])
                ->post($this->apiUrl, [
                    'command' => 'get_available_vacancies',
                    'payload' => [
                        'companyId' => $this->companyId,
                        'offset' => $offset,
                        'limit' => $limit,
                        'orderBy' => [
                            'name' => 'createdAt',
                            'order' => 'desc',
                        ],
                        'options' => [
                            'filters' => true,
                        ],
                        'subdomain' => $this->subdomain,
                    ],
                ]);

            $response->throw();

            $data = $response->json('result.data');
            if (!is_array($data)) {
                throw new RuntimeException(
                    'A IziRH retornou uma estrutura inválida ao listar vagas da Embraer.'
                );
            }

            $reportedTotal = $response->json('result.vacanciesNumber');
            if (is_numeric($reportedTotal)) {
                $total = (int) $reportedTotal;
            }

            if ($data === []) {
                break;
            }

            foreach ($data as $item) {
                if (!is_array($item)) {
                    continue;
                }

                $vacancy = $this->normalizeVacancy($item);
                if ($vacancy !== null) {
                    $vacancies[] = $vacancy;
                }

                if (count($vacancies) >= $this->maxJobs) {
                    break;
                }
            }

            $offset += count($data);

            if (
                count($data) < $limit
                || ($total !== null && $offset >= $total)
            ) {
                break;
            }
        }

        return $vacancies;
    }

    private function normalizeVacancy(array $item): ?array
    {
        $id = trim((string) ($item['id'] ?? ''));
        $title = trim((string) ($item['name'] ?? ''));

        if ($id === '' || $title === '' || !$this->isTechnologyVacancy($title)) {
            return null;
        }

        $createdAt = $item['createdAt'] ?? null;
        if (!is_string($createdAt) || trim($createdAt) === '') {
            return null;
        }

        try {
            $publishedAt = CarbonImmutable::parse($createdAt)->utc()->toIso8601String();
        } catch (Throwable) {
            return null;
        }

        $city = $this->stringValue($item['city'] ?? null);
        $state = $this->stringValue($item['state'] ?? null);
        $location = implode(', ', array_filter([$city, $state, 'Brasil']));

        $workModel = $this->stringValue(
            is_array($item['workModel'] ?? null)
                ? ($item['workModel']['name'] ?? null)
                : ($item['workModel'] ?? null)
        );

        $employmentType = $this->stringValue(
            is_array($item['typeContraction'] ?? null)
                ? ($item['typeContraction']['name'] ?? null)
                : ($item['typeContraction'] ?? null)
        );

        $benefits = $item['benefits'] ?? [];
        if (!is_array($benefits)) {
            $benefits = [];
        }

        $benefits = array_values(array_filter(
            array_map(fn ($benefit) => $this->stringValue($benefit), $benefits)
        ));

        $pcd = ($item['pcd'] ?? false) === true;
        $pcdCategory = $this->stringValue($item['pcdCategory'] ?? null);

        $description = [
            'Oportunidade publicada no portal oficial de carreiras da Embraer.',
            'Localidade: ' . ($location !== '' ? $location : 'Não informada.'),
        ];

        if ($workModel !== null) {
            $description[] = 'Modelo de trabalho: ' . $workModel . '.';
        }

        if ($employmentType !== null) {
            $description[] = 'Tipo de contratação: ' . $employmentType . '.';
        }

        if ($pcd) {
            $description[] = 'A oportunidade está identificada pela empresa como aberta também para pessoas com deficiência (PCD).';
        }

        if ($pcdCategory !== null) {
            $description[] = 'Categoria PCD informada pela plataforma: ' . $pcdCategory . '.';
        }

        if ($benefits !== []) {
            $description[] = 'Benefícios informados: ' . implode(', ', $benefits) . '.';
        }

        $description[] = 'A API pública consultada não fornece a descrição completa nem o link individual de candidatura. Consulte o portal oficial e pesquise pelo título da oportunidade.';

        if (
            $this->locationFilter !== null
            && !$this->locationFilter->isEligibleForCollection(
                $location,
                $title,
                implode(' ', $description),
                $this->normalizeWorkModel($workModel)
            )
        ) {
            return null;
        }

        return [
            'title' => $title,
            'company' => $this->companyName,
            'description' => implode("\n\n", $description),
            'location' => $location !== '' ? $location : 'Brasil',
            'city' => $city,
            'state' => $state,
            'country' => 'Brasil',
            'country_code' => 'BR',
            'work_model' => $this->normalizeWorkModel($workModel),
            'employment_type' => $employmentType,
            'salary' => null,
            // A listagem pública não fornece uma URL individual de candidatura.
            // Usamos somente o portal oficial, sem fabricar rotas por ID.
            'application_url' => $this->careerUrl,
            'source_url' => $this->careerUrl,
            'external_id' => $id,
            'original_published_at' => $publishedAt,
            'source_is_technology' => true,
        ];
    }

    private function isTechnologyVacancy(string $title): bool
    {
        $normalized = Str::ascii(mb_strtolower($title));

        if (preg_match(
            '/\\b(dados|data|bi|business intelligence|analytics|ciencia de dados|machine learning|engenharia de dados|crm|erp|sap|abap)\\b/i',
            $normalized
        ) === 1) {
            return false;
        }

        return preg_match(
            '/\\b(desenvolvedor|desenvolvedora|developer|programador|programadora|software engineer|engenheiro de software|analista de sistemas|administrador de sistemas|infraestrutura de ti|infraestrutura|devops|cloud|sre|qa|quality assurance|testes de software|seguranca da informacao|ciberseguranca|cybersecurity|redes de computadores|network engineer|suporte tecnico de ti|analista de suporte de ti|suporte de ti|tecnico de informatica|tecnico de ti|it support|help desk|service desk|telecomunicacoes)\\b/i',
            $normalized
        ) === 1;
    }

    private function normalizeWorkModel(?string $workModel): ?string
    {
        $normalized = Str::ascii(mb_strtolower(trim((string) $workModel)));

        return match ($normalized) {
            'remoto', 'remote' => 'Remoto',
            'hibrido', 'hybrid' => 'Híbrido',
            'presencial', 'on-site', 'onsite' => 'Presencial',
            default => $workModel,
        };
    }

    private function stringValue(mixed $value): ?string
    {
        if (!is_string($value) && !is_numeric($value)) {
            return null;
        }

        $value = trim((string) $value);

        return $value !== '' ? $value : null;
    }
}
