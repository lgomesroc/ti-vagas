<?php

namespace App\Support;

/**
 * Conta por motivo as vagas descartadas pelo importador, para que o resumo de
 * uma coleta explique "Ignoradas" em vez de mostrar apenas um total.
 */
final class SkipReasonCounter
{
    /** @var array<string,int> */
    private array $counts = [];

    /**
     * Callback compatível com o terceiro parâmetro de VacancyImporter::importFetched().
     */
    public function callback(): callable
    {
        return function (string $reason, array $data = []): void {
            $this->record($reason);
        };
    }

    public function record(string $reason): void
    {
        $this->counts[$reason] = ($this->counts[$reason] ?? 0) + 1;
    }

    public function total(): int
    {
        return array_sum($this->counts);
    }

    /**
     * Motivos do mais para o menos frequente.
     *
     * @return array<int,array{0:string,1:int}>
     */
    public function rows(): array
    {
        $counts = $this->counts;
        arsort($counts);

        return array_map(
            static fn (string $reason, int $count): array => [$reason, $count],
            array_keys($counts),
            array_values($counts)
        );
    }

    /**
     * @return array<string,int>
     */
    public function toArray(): array
    {
        $counts = $this->counts;
        arsort($counts);

        return $counts;
    }
}
