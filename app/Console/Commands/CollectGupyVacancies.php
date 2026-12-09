<?php

namespace App\Console\Commands;

use App\Sources\GupyGlobalSource;
use App\Sources\GupySource;
use App\Services\VacancyImporter;
use App\Services\VacancySourceFactory;
use App\Support\SkipReasonCounter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class CollectGupyVacancies extends Command
{
    protected $signature = 'vacancies:collect-gupy
        {--lookback-days= : Ignora a última coleta e busca vagas publicadas nos últimos N dias (1 a 60), para reativar vagas encerradas por engano}';
    protected $description = 'Coleta vagas pela API global pública da Gupy';

    public function handle(VacancySourceFactory $factory, VacancyImporter $importer): int
    {
        $lock = Cache::lock('vacancies:gupy-global:collector', 3600);
        if (!$lock->get()) {
            $this->warn('A coleta global da Gupy já está em execução.');
            return self::SUCCESS;
        }

        $startedAt = microtime(true);
        try {
            $source = $factory->make('gupy-global');

            $lookbackDays = $this->option('lookback-days');
            if ($lookbackDays !== null && $lookbackDays !== '') {
                if (!ctype_digit((string) $lookbackDays) || (int) $lookbackDays < 1 || (int) $lookbackDays > 60) {
                    $this->error('--lookback-days deve ser um número inteiro entre 1 e 60.');
                    return self::INVALID;
                }

                if ($source instanceof GupyGlobalSource) {
                    $source->withLookbackDays((int) $lookbackDays);
                    $this->line("Varredura profunda: buscando vagas dos últimos {$lookbackDays} dias.");
                }
            }

            $vacancies = $source->fetch();
            if ($vacancies instanceof \Traversable) {
                $vacancies = iterator_to_array($vacancies, false);
            }

            // Alguns portais Gupy dedicados precisam de consulta pelo próprio board.
            // Os resultados entram na mesma identidade global para evitar duplicidade
            // quando a busca global também retornar o mesmo anúncio.
            $vacanciesById = [];
            foreach ($vacancies as $vacancy) {
                if (is_array($vacancy) && isset($vacancy['external_id'])) {
                    $vacanciesById[(string) $vacancy['external_id']] = $vacancy;
                }
            }

            $targetedReceived = 0;
            foreach (config('vacancy_sources.gupy.targeted_companies', []) as $subdomain => $company) {
                $boardSource = new GupySource(
                    subdomain: $subdomain,
                    companyName: $company['name'] ?? $subdomain,
                    caBundle: config('vacancy_sources.gupy.ca_bundle'),
                    maxJobs: (int) config('vacancy_sources.gupy.max_jobs', 200),
                    baseUrl: $company['url'] ?? null,
                    technologyOnly: (bool) ($company['technology_only'] ?? false),
                );

                foreach ($boardSource->fetch() as $vacancy) {
                    if (!is_array($vacancy) || !isset($vacancy['external_id'])) {
                        continue;
                    }

                    $vacanciesById[(string) $vacancy['external_id']] = $vacancy;
                    $targetedReceived++;
                }
            }

            $vacancies = array_slice(array_values($vacanciesById), 0, 3000);
            $received = count($vacancies);
            $skipReasons = new SkipReasonCounter();
            $result = $importer->importFetched($source->name(), $vacancies, $skipReasons->callback());

            // Só avança a janela depois que a importação terminou sem exceções.
            Cache::put(
                GupyGlobalSource::LAST_SUCCESSFUL_AT_KEY,
                now()->toIso8601String(),
                now()->addDays(90)
            );

            $diagnostics = $source->diagnostics();
            $this->line("Vagas recebidas dos boards Gupy monitorados: {$targetedReceived}");
            $this->table(
                ['Recebidas', 'Novas', 'Atualizadas', 'Ignoradas', 'Tempo (s)'],
                [[
                    $received, $result['created'], $result['updated'], $result['skipped'],
                    round(microtime(true) - $startedAt, 2),
                ]]
            );
            if ($skipReasons->total() > 0) {
                $this->line('Motivos das vagas ignoradas:');
                $this->table(['Motivo', 'Quantidade'], $skipReasons->rows());
                foreach ($skipReasons->samples() as $reason => $titles) {
                    $this->line('  ' . $reason . ': ' . implode(' | ', $titles));
                }
            }
            $this->table(
                ['Métrica', 'Quantidade'],
                array_map(
                    static fn (string $key, mixed $value): array => [$key, $value],
                    array_keys($diagnostics),
                    array_values($diagnostics)
                )
            );

            Log::info('Gupy global: importação concluída.', [
                'result' => $result,
                'diagnostics' => $diagnostics,
                'skip_reasons' => $skipReasons->toArray(),
                'targeted_boards_received' => $targetedReceived,
                'duration_seconds' => round(microtime(true) - $startedAt, 2),
            ]);
            return self::SUCCESS;
        } catch (Throwable $exception) {
            Log::error('Gupy global: falha na coleta/importação.', ['error' => $exception->getMessage()]);
            $this->error($exception->getMessage());
            return self::FAILURE;
        } finally {
            $lock->release();
        }
    }
}
