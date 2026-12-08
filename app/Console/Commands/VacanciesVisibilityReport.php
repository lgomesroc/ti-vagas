<?php

namespace App\Console\Commands;

use App\Services\Geo\MunicipalityDirectory;
use App\Services\VacancyVisibilityReport;
use Illuminate\Console\Command;

class VacanciesVisibilityReport extends Command
{
    protected $signature = 'vacancies:visibility-report
        {--source=* : Prefixo da fonte (repetível). Padrão: gupy e inhire}
        {--ibge=3304557 : Código IBGE do município do visitante (padrão: Rio de Janeiro)}';

    protected $description = 'Somente leitura: mostra quantas vagas de cada fonte estão ocultas do portal e por quê';

    public function handle(VacancyVisibilityReport $report, MunicipalityDirectory $directory): int
    {
        $prefixes = array_values(array_filter(array_map('trim', (array) $this->option('source'))));
        if ($prefixes === []) {
            $prefixes = ['gupy', 'inhire'];
        }

        $ibge = (string) $this->option('ibge');
        $municipality = $directory->find($ibge);
        $scope = $municipality !== null ? $directory->scopeFor($municipality) : null;

        $this->line($scope !== null
            ? "Visitante simulado: {$municipality['name']} (região: {$scope->label})"
            : "Município {$ibge} não encontrado; a região será ignorada (só vagas remotas contam como visíveis).");

        foreach ($prefixes as $prefix) {
            $data = $report->build($prefix, $scope);

            $this->newLine();
            $this->info("=== Fonte: {$prefix}* ({$data['total']} vagas gravadas) ===");

            $this->table(
                ['Status de disponibilidade', 'Vagas'],
                array_map(fn ($status, $total) => [$status, $total], array_keys($data['by_status']), array_values($data['by_status']))
            );

            $this->table(['Funil de visibilidade (vagas active/suspect)', 'Vagas'], [
                ['Sem data de publicação', $data['outside_window']['no_date']],
                ['Publicadas há mais de 60 dias', $data['outside_window']['older_than_60_days']],
                ['Com data no futuro', $data['outside_window']['future']],
                ['Candidatas (dentro da janela de 60 dias)', $data['candidates']],
                ['  ocultas por filtro editorial/descrição/título', $data['hidden_editorial']],
                ['  passam no filtro editorial', $data['visible_editorial']],
                ['    ocultas pela região do visitante', $data['hidden_region']],
                ['      das quais sem município identificado', $data['hidden_region_without_municipality']],
                ['    VISÍVEIS para o visitante simulado', $data['visible_region']],
            ]);

            if ($data['expired_reasons'] !== []) {
                $this->line('Principais motivos de vagas marcadas como encerradas (expired):');
                $this->table(['Motivo', 'Vagas'], $data['expired_reasons']);
            }
        }

        return self::SUCCESS;
    }
}
