<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Remove da fila de coleta os jobs que nunca serão processados.
 *
 * Cada execução da Automação despacha novamente todas as fontes. Jobs que
 * ficaram de execuções anteriores são apenas acúmulo e, se um deles estiver
 * corrompido, o worker falha ao reservá-lo, conclui que a fila está vazia e
 * encerra antes de processar as fontes (o acúmulo chegou a milhares de jobs).
 */
class PruneVacancyQueue extends Command
{
    protected $signature = 'vacancies:queue-prune
        {--minutes=60 : Remove jobs criados há mais que este número de minutos}
        {--max-attempts=3 : Remove jobs que já atingiram este número de tentativas}
        {--dry-run : Apenas mostra o que seria removido}';

    protected $description = 'Remove jobs de coleta acumulados ou travados da fila de vagas';

    public function handle(): int
    {
        if (!Schema::hasTable('jobs')) {
            $this->line('Tabela jobs inexistente.');

            return self::SUCCESS;
        }

        $queue = (string) config('queue.connections.database.queue', 'vacancies');
        $minutes = max(1, (int) $this->option('minutes'));
        $maxAttempts = max(1, (int) $this->option('max-attempts'));
        $cutoff = now()->subMinutes($minutes)->getTimestamp();

        // A fila "vacancies" é exclusiva da Automação; o job que trava o worker
        // pode nem ser de coleta (payload corrompido ou classe antiga), então o
        // filtro é só pela idade e pelas tentativas.
        $stale = fn () => DB::table('jobs')
            ->where('queue', $queue)
            ->where(fn ($query) => $query
                ->where('created_at', '<', $cutoff)
                ->orWhere('attempts', '>=', $maxAttempts));

        $total = $stale()->count();

        // Os primeiros da fila são os que o worker tenta reservar primeiro:
        // mostrá-los ajuda a identificar o job que travava o processamento.
        $oldest = $stale()->orderBy('id')->limit(5)
            ->get(['id', 'attempts', 'reserved_at', 'available_at', 'created_at', 'payload'])
            ->map(fn ($job): array => [
                $job->id,
                $job->attempts,
                $this->formatTimestamp($job->reserved_at),
                $this->formatTimestamp($job->available_at),
                $this->formatTimestamp($job->created_at),
                $this->sourceName((string) $job->payload),
            ])->all();

        $this->line("Fila: {$queue}");
        $this->line("Jobs de coleta acumulados ou travados: {$total}");

        if ($oldest !== []) {
            $this->table(['ID', 'Tentativas', 'Reservado', 'Disponível', 'Criado', 'Fonte'], $oldest);
        }

        if ($total === 0 || $this->option('dry-run')) {
            return self::SUCCESS;
        }

        $deleted = 0;

        // Remove em lotes para não segurar a tabela por muito tempo.
        do {
            $ids = $stale()->orderBy('id')->limit(500)->pluck('id')->all();
            $deleted += $ids === [] ? 0 : DB::table('jobs')->whereIn('id', $ids)->delete();
        } while ($ids !== []);

        $this->info("Jobs removidos: {$deleted}");

        return self::SUCCESS;
    }

    private function formatTimestamp(mixed $value): string
    {
        return is_numeric($value) ? date('Y-m-d H:i:s', (int) $value) : '-';
    }

    private function sourceName(string $payload): string
    {
        return preg_match('/\\\\?"sourceName\\\\?";s:\d+:\\\\?"([^"\\\\]+)/', $payload, $match) ? $match[1] : '?';
    }
}
