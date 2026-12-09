<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Relatório somente leitura da fila de coleta: o passo "coletar todas as fontes"
 * apenas enfileira jobs; quem os processa pode ser outro worker. Este resumo
 * mostra o que ficou na fila e quais fontes falharam, e por quê.
 */
class VacanciesQueueReport extends Command
{
    protected $signature = 'vacancies:queue-report {--hours=6 : Janela de falhas recentes}';

    protected $description = 'Mostra jobs pendentes e falhas recentes da fila de coleta (somente leitura)';

    public function handle(): int
    {
        $queue = (string) config('queue.connections.database.queue', 'vacancies');
        $hours = max(1, (int) $this->option('hours'));

        if (Schema::hasTable('jobs')) {
            $row = DB::table('jobs')->where('queue', $queue)
                ->selectRaw('count(*) as total, count(reserved_at) as reserved')
                ->first();

            $this->table(['Fila', 'Pendentes', 'Em processamento'], [[
                $queue, (int) ($row->total ?? 0), (int) ($row->reserved ?? 0),
            ]]);
        }

        if (!Schema::hasTable('failed_jobs')) {
            $this->line('Tabela failed_jobs inexistente.');

            return self::SUCCESS;
        }

        $failed = DB::table('failed_jobs')
            ->where('queue', $queue)
            ->where('failed_at', '>=', now()->subHours($hours))
            ->orderByDesc('failed_at')
            ->limit(60)
            ->get(['payload', 'exception', 'failed_at']);

        $this->line("Falhas nas últimas {$hours}h: " . $failed->count());

        $rows = $failed->map(function ($job): array {
            $payload = json_decode((string) $job->payload, true) ?: [];
            $command = (string) ($payload['data']['command'] ?? '');
            $source = preg_match('/"sourceName";s:\\d+:"([^"]+)"/', $command, $match) ? $match[1] : '?';
            $error = strtok((string) $job->exception, "\n") ?: '';

            return [$source, mb_substr($error, 0, 150)];
        })->all();

        if ($rows !== []) {
            $this->table(['Fonte', 'Erro'], $rows);
        }

        return self::SUCCESS;
    }
}
