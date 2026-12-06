<?php

namespace App\Sources;

use Illuminate\Support\Carbon;
use RuntimeException;
use Throwable;
use DOMDocument;
use DOMXPath;

/**
 * Coleta estrita do board de uma única empresa. Diferente de GupySource, falhas
 * nunca viram "zero vagas": são lançadas ou registradas em diagnostics().
 *
 * As vagas usam a identidade 'gupy-global' para não duplicar o que a busca
 * global e os coletores antigos já gravaram.
 */
class GupyCompanySource extends GupySource
{
    private array $diagnostics = [];

    public function __construct(
        private readonly string $key,
        string $companyName,
        private readonly string $url,
        ?string $caBundle = null,
        int $maxJobs = 500,
        bool $technologyOnly = false,
        private readonly int $requestDelayMs = 500,
    ) {
        parent::__construct($key, $companyName, $caBundle, $maxJobs, $url, $technologyOnly);
    }

    public function name(): string
    {
        return 'gupy-global';
    }

    public function diagnostics(): array
    {
        return $this->diagnostics;
    }

    public function fetch(): iterable
    {
        $baseUrl = rtrim($this->url, '/');
        $this->diagnostics = [
            'company' => $this->key,
            'url' => $baseUrl . '/',
            'pages' => 0,
            'found' => 0,
            'details' => 0,
            'duplicates' => 0,
            'discards' => [],
            'errors' => [],
        ];

        $response = $this->request($baseUrl . '/');

        if (!$response->successful()) {
            throw new RuntimeException("HTTP {$response->status()} ao consultar {$baseUrl}/.");
        }

        $this->diagnostics['pages'] = 1;
        $ids = $this->listedIds($response->body());
        $this->diagnostics['found'] = count($ids);

        $unique = array_values(array_unique($ids));
        $this->diagnostics['duplicates'] = count($ids) - count($unique);

        if (count($unique) > $this->maxJobs) {
            $this->diagnostics['errors'][] = sprintf(
                'Limite de %d vagas atingido; %d não consultadas.',
                $this->maxJobs,
                count($unique) - $this->maxJobs
            );
            $unique = array_slice($unique, 0, $this->maxJobs);
        }

        $jobs = [];
        $parseFailures = 0;

        foreach ($unique as $id) {
            if ($this->requestDelayMs > 0) {
                usleep($this->requestDelayMs * 1000);
            }

            $jobUrl = $baseUrl . '/jobs/' . $id;

            try {
                $detail = $this->request($jobUrl);
                $this->diagnostics['details']++;

                if (in_array($detail->status(), [404, 410], true)) {
                    $this->discard($id, 'job_not_found');
                    continue;
                }

                if (!$detail->successful()) {
                    $this->fail($id, 'http_error', "HTTP {$detail->status()}");
                    continue;
                }

                $job = $this->parseJobPage($detail->body(), $jobUrl, $baseUrl, $id);

                if ($job === null) {
                    $reason = $this->discardReason ?? 'unknown';

                    if (in_array($reason, ['job_data_not_found', 'missing_title'], true)) {
                        $parseFailures++;
                        $this->fail($id, $reason, 'falha de extração');
                    } else {
                        $this->discard($id, $reason);
                    }

                    continue;
                }

                $job = $this->adapt($job, $detail->body());

                if (in_array($job['employment_type'], ['Estágio', 'Trainee'], true)) {
                    $this->discard($id, 'internship_or_trainee');
                    continue;
                }

                $jobs[] = $job;
            } catch (Throwable $exception) {
                $this->fail($id, 'request_failed', $exception->getMessage());
            }
        }

        if ($unique !== [] && $parseFailures === count($unique)) {
            throw new RuntimeException('Nenhuma página de vaga pôde ser interpretada; a estrutura da Gupy pode ter mudado.');
        }

        // Boards distintos podem reutilizar o mesmo ID numérico. Mantemos
        // a identidade histórica de Montreal para atualizar o piloto existente;
        // as demais empresas recebem um ID composto para não sobrescrever vagas.
        if ($this->key !== 'montreal') {
            foreach ($jobs as &$job) {
                $job['external_id'] = $this->key . ':' . (string) ($job['external_id'] ?? '');
            }
            unset($job);
        }

        return $jobs;
    }

    private function request(string $url)
    {
        for ($attempt = 1; ; $attempt++) {
            $response = $this->http()->get($url);

            if ($response->status() !== 429 || $attempt >= 3) {
                return $response;
            }

            usleep($this->requestDelayMs * 4000 * $attempt);
        }
    }

    /** @return list<string> */
    private function listedIds(string $html): array
    {
        $pageProps = $this->extractNextData($html)['props']['pageProps'] ?? null;
        $jobs = is_array($pageProps) ? ($pageProps['jobs'] ?? null) : null;

        if (!is_array($jobs) || !array_is_list($jobs)) {
            throw new RuntimeException('Estrutura inesperada: props.pageProps.jobs não encontrado no board.');
        }

        // Proteção: se a Gupy passar a paginar, a coleta falha em vez de ficar incompleta.
        $pagination = is_array($pageProps['pagination'] ?? null) ? $pageProps['pagination'] : [];
        $total = $pagination['total'] ?? $pageProps['total'] ?? null;

        if (
            ($pagination['totalPages'] ?? $pageProps['totalPages'] ?? 1) > 1
            || (is_numeric($total) && $total > count($jobs))
        ) {
            throw new RuntimeException('O board indica paginação, ainda não suportada; coleta incompleta recusada.');
        }

        if ($jobs === [] && preg_match('~href=["\'][^"\']*/jobs/\d+~', $html) === 1) {
            throw new RuntimeException('Estrutura inesperada: lista vazia, mas a página contém links de vagas.');
        }

        $ids = [];

        foreach ($jobs as $job) {
            $id = is_array($job) ? ($job['id'] ?? null) : null;

            if (!is_scalar($id) || preg_match('/^\d+$/', (string) $id) !== 1) {
                throw new RuntimeException('Estrutura inesperada: vaga sem id numérico na lista do board.');
            }

            $ids[] = (string) $id;
        }

        return $ids;
    }

    /** Converte para o formato gravado pelo coletor global e marca vagas encerradas. */
    private function adapt(array $job, string $html): array
    {
        $data = $this->extractNextData($html)['props']['pageProps']['job'] ?? [];

        $job['work_model'] = match ($job['work_model']) {
            'remote' => 'Remoto',
            'hybrid' => 'Híbrido',
            'onsite' => 'Presencial',
            default => null,
        };

        $type = strtolower((string) ($data['jobType'] ?? ''));
        $job['employment_type'] = match (true) {
            $type === 'vacancy_type_effective' => 'CLT',
            $type === 'vacancy_legal_entity' => 'PJ',
            $type === 'vacancy_type_freelancer' => 'Freelance',
            $type === 'vacancy_type_internship', $job['employment_type'] === 'internship' => 'Estágio',
            $type === 'vacancy_type_trainee' => 'Trainee',
            $type === 'vacancy_type_temporary', $job['employment_type'] === 'temporary' => 'Temporário',
            default => null,
        };

        if ($job['city'] === null && $job['state'] === null && $job['location'] === 'Brasil') {
            $hasCountry = isset($data['addressCountry']);
            $job['location'] = $hasCountry ? 'Brasil' : null;
        }

        if ($this->isClosed($data, $html)) {
            $job['status'] = 'closed';
        }

        return $job;
    }

    private function isClosed(array $data, string $html): bool
    {
        $expiresAt = $data['expiresAt'] ?? null;

        if (is_string($expiresAt) && trim($expiresAt) !== '') {
            try {
                // Uma data sem horário vale até o fim do dia.
                $date = Carbon::parse($expiresAt);

                if ((strlen($expiresAt) === 10 ? $date->endOfDay() : $date)->isPast()) {
                    return true;
                }
            } catch (Throwable) {
                // Data ilegível não encerra a vaga.
            }
        }

        $status = strtolower((string) ($data['status'] ?? ''));

        if (in_array($status, ['closed', 'canceled', 'cancelled', 'frozen'], true)) {
            return true;
        }

        $dom = new DOMDocument();
        @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
        $buttons = (new DOMXPath($dom))->query('//button|//h1|//h2|//h3|//h4');

        foreach ($buttons ?: [] as $node) {
            if (preg_match('/candidaturas encerradas|inscri[çc][õo]es encerradas/iu', $node->textContent) === 1) {
                return true;
            }
        }

        return false;
    }

    private function discard(string $id, string $reason): void
    {
        $this->diagnostics['discards'][] = ['id' => $id, 'reason' => $reason];
    }

    private function fail(string $id, string $reason, string $message): void
    {
        $this->discard($id, $reason);
        $this->diagnostics['errors'][] = "Vaga {$id}: {$message}";
    }
}
