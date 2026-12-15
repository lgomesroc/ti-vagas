<?php

namespace App\Console\Commands;

use App\Services\VacancyEditorialFilter;
use App\Services\VacancyImporter;
use App\Sources\GupyCompanySource;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class CollectGupyCompanyVacancies extends Command
{
    protected $signature = 'vacancies:collect-gupy-company
        {--company= : Chave da empresa em config/vacancy_source_fragments/gupy.php}
        {--all : Todas as empresas habilitadas, uma por vez}
        {--list : Imprime em JSON as chaves habilitadas}
        {--dry-run : Consulta e diagnostica sem gravar no banco}';

    protected $description = 'Coleta vagas diretamente do board Gupy de cada empresa';

    public function handle(VacancyImporter $importer, VacancyEditorialFilter $filter): int
    {
        $companies = array_replace(
            config('vacancy_sources.gupy.companies', []),
            config('vacancy_sources.gupy.targeted_companies', [])
        );
        $default = (bool) config('vacancy_sources.gupy.individual.enabled_by_default', false);
        $enabled = array_filter($companies, static fn (array $c): bool => (bool) ($c['enabled'] ?? $default));

        if ($this->option('list')) {
            $this->line(json_encode(array_map('strval', array_keys($enabled))));

            return self::SUCCESS;
        }

        $key = trim((string) $this->option('company'));

        if (($key === '') === !$this->option('all')) {
            $this->error('Informe --company=<chave> ou --all (apenas um dos dois).');

            return self::INVALID;
        }

        if ($key !== '') {
            if (!isset($companies[$key])) {
                $this->error("Empresa não cadastrada: {$key}");

                return self::FAILURE;
            }

            if (!isset($enabled[$key])) {
                $this->error("Empresa desabilitada: {$key}");

                return self::FAILURE;
            }

            $enabled = [$key => $enabled[$key]];
        }

        if ($enabled === []) {
            $this->error('Nenhuma empresa habilitada.');

            return self::FAILURE;
        }

        // Mesmo lock do coletor global: ambos gravam com a mesma identidade.
        $lock = null;

        if (!$this->option('dry-run')) {
            // Cada workflow individual trava apenas sua empresa. A execução
            // --all continua usando o lock global para evitar sobreposição.
            $lockKey = $key !== ''
                ? 'vacancies:gupy-company:' . $key . ':collector'
                : 'vacancies:gupy-global:collector';
            $lock = Cache::lock($lockKey, 3600);

            if (!$lock->get()) {
                $this->error('Outra coleta Gupy está em execução; nada foi coletado.');

                return self::FAILURE;
            }
        }

        $failed = [];

        try {
            foreach ($enabled as $companyKey => $company) {
                if (!$this->collect((string) $companyKey, $company, $importer, $filter)) {
                    $failed[] = $companyKey;
                }
            }
        } finally {
            $lock?->release();
        }

        if ($failed !== []) {
            $this->error('Empresas com falha: ' . implode(', ', $failed));

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    private function collect(string $key, array $company, VacancyImporter $importer, VacancyEditorialFilter $filter): bool
    {
        $source = null;
        $result = ['created' => 0, 'updated' => 0, 'skipped' => 0];
        $discards = [];
        $errors = [];
        $dryRun = (bool) $this->option('dry-run');

        try {
            $source = new GupyCompanySource(
                key: $key,
                companyName: $company['name'] ?? $key,
                url: $company['url'] ?? "https://{$key}.gupy.io/",
                caBundle: config('vacancy_sources.gupy.ca_bundle'),
                maxJobs: (int) ($company['max_jobs'] ?? config('vacancy_sources.gupy.individual.max_jobs', 500)),
                technologyOnly: (bool) ($company['technology_only'] ?? false),
                requestDelayMs: (int) ($company['request_delay_ms'] ?? config('vacancy_sources.gupy.individual.request_delay_ms', 500)),
            );
            $jobs = $source->fetch();

            if ($dryRun) {
                foreach ($jobs as $job) {
                    $eligible = !isset($job['status']) && $filter->isEligible($job, $source->name());
                    $this->line(sprintf(
                        '[simulação] %s | %s | %s | publicada em %s | %s',
                        $job['external_id'],
                        $job['title'],
                        $job['location'] ?? 'sem local',
                        $job['original_published_at'] ?? '?',
                        isset($job['status']) ? 'encerrada' : ($eligible ? 'passa no filtro editorial' : 'reprovada no filtro editorial')
                    ));
                }
            } else {
                $result = $importer->importFetched(
                    $source->name(),
                    $jobs,
                    static function (string $reason, array $data) use (&$discards): void {
                        $discards[] = ['id' => $data['external_id'] ?? null, 'reason' => $reason];
                    }
                );
            }
        } catch (Throwable $exception) {
            $errors[] = $exception->getMessage();
        }

        $diagnostics = $source?->diagnostics() ?? [];
        $discards = array_merge($diagnostics['discards'] ?? [], $discards);
        $errors = array_merge($diagnostics['errors'] ?? [], $errors);
        $crossDuplicates = count(array_filter($discards, static fn (array $d): bool => $d['reason'] === 'duplicate_in_another_source'));

        $report = [
            'empresa' => $key,
            'url' => $diagnostics['url'] ?? ($company['url'] ?? null),
            'status' => $errors === [] ? 'sucesso' : 'falha',
            'paginas' => $diagnostics['pages'] ?? 0,
            'encontradas' => $diagnostics['found'] ?? 0,
            'detalhes_consultados' => $diagnostics['details'] ?? 0,
            'novas' => $result['created'],
            'atualizadas' => $result['updated'],
            'duplicidades' => ($diagnostics['duplicates'] ?? 0) + $crossDuplicates,
            'descartadas' => count($discards),
        ];

        $this->table(['Métrica', 'Valor'], array_map(null, array_keys($report), array_values($report)));

        foreach ($discards as $discard) {
            $this->line("Descarte {$discard['id']}: {$discard['reason']}");
        }

        foreach ($errors as $error) {
            $this->error($error);
        }

        Log::log($errors === [] ? 'info' : 'error', 'Gupy por empresa: execução encerrada.', $report + [
            'descartes' => $discards,
            'erros' => $errors,
            'simulacao' => $dryRun,
        ]);

        return $errors === [];
    }
}
