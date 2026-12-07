<?php

namespace App\\Console\\Commands;

use App\\Models\\Vacancy;
use App\\Services\\VacancyLinkChecker;
use Illuminate\\Console\\Command;
use Throwable;

class CheckVacancyLinks extends Command
{
    protected $signature = 'vacancies:check-links
        {--limit=500 : Quantidade máxima de links verificados nesta execução}
        {--expired-only : Verifica exclusivamente vagas encerradas elegíveis para reavaliação}
        {--dry-run : Apenas informa quantas vagas seriam verificadas, sem acessar os links}';

    protected $description = 'Verifica os links de candidatura e registra o histórico de disponibilidade';

    public function handle(VacancyLinkChecker $checker): int
    {
        $limit = max(1, (int) $this->option('limit'));
        $expiredOnly = (bool) $this->option('expired-only');
        $dryRun = (bool) $this->option('dry-run');
        $expiredRecheckAfter = now()->subDays(7);

        $query = Vacancy::query()
            ->whereNotNull('application_url')
            ->where('application_url', '!=', '')
            ->where(function ($query) use ($expiredRecheckAfter, $expiredOnly): void {
                if ($expiredOnly) {
                    $query->where(function ($expired) use ($expiredRecheckAfter): void {
                        $expired->where('availability_status', 'expired')
                            ->where(function ($stale) use ($expiredRecheckAfter): void {
                                $stale->whereNull('availability_checked_at')
                                    ->orWhere('availability_checked_at', '<=', $expiredRecheckAfter);
                            });
                    });

                    return;
                }

                $query->whereIn('availability_status', ['active', 'suspect'])
                    ->orWhere(function ($expired) use ($expiredRecheckAfter): void {
                        $expired->where('availability_status', 'expired')
                            ->where(function ($stale) use ($expiredRecheckAfter): void {
                                $stale->whereNull('availability_checked_at')
                                    ->orWhere('availability_checked_at', '<=', $expiredRecheckAfter);
                            });
                    });
            });

        $eligibleCount = (clone $query)->count();

        $vacancies = (clone $query)
            ->orderByRaw('availability_checked_at IS NULL DESC')
            ->orderBy('availability_checked_at')
            ->orderBy('id')
            ->limit($limit)
            ->get();

        $this->info('Vagas elegíveis para verificação: ' . $eligibleCount);
        $this->line('Lote selecionado: ' . $vacancies->count());
        $this->line('Modo: ' . ($expiredOnly ? 'somente encerradas' : 'todas as situações verificáveis'));

        if ($dryRun) {
            $this->newLine();
            $this->comment('Simulação concluída. Nenhuma URL foi acessada e nenhum registro foi alterado.');

            foreach ($vacancies->take(20) as $vacancy) {
                $this->line("#{$vacancy->id} {$vacancy->company} — {$vacancy->title}");
            }

            if ($vacancies->count() > 20) {
                $this->line('... e mais ' . ($vacancies->count() - 20) . ' vaga(s) neste lote.');
            }

            return self::SUCCESS;
        }

        $totals = [
            'active' => 0,
            'suspect' => 0,
            'expired' => 0,
            'failed' => 0,
        ];

        foreach ($vacancies as $vacancy) {
            try {
                $status = $checker->check($vacancy);
                $totals[$status]++;
                $this->line("#{$vacancy->id} {$vacancy->company} — {$status}");
            } catch (Throwable $exception) {
                $totals['failed']++;
                report($exception);
                $this->error("#{$vacancy->id} {$vacancy->company} — falha inesperada: {$exception->getMessage()}");
            }
        }

        $this->newLine();
        $this->info('Verificação de links concluída.');
        $this->line('Links verificados: ' . $vacancies->count());
        $this->line('Reativadas: ' . $totals['active']);
        $this->line('Suspeitas: ' . $totals['suspect']);
        $this->line('Continuam encerradas: ' . $totals['expired']);
        $this->line('Falhas internas: ' . $totals['failed']);

        return $totals['failed'] > 0
            ? self::FAILURE
            : self::SUCCESS;
    }
}
