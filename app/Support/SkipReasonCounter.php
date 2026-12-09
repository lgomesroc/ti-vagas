<?php

namespace App\Support;

/**
 * Conta por motivo as vagas descartadas pelo importador, para que o resumo de
 * uma coleta explique "Ignoradas" em vez de mostrar apenas um total.
 */
final class SkipReasonCounter
{
    private const MAX_SAMPLES = 5;

    /** @var array<string,int> */
    private array $counts = [];

    /**
     * Callback compatível com o terceiro parâmetro de VacancyImporter::importFetched().
     */
    public function callback(): callable
    {
        return function (string $reason, array $data = []): void {
            $this->record($reason, $data);
        };
    }

    /** @var array<string,array<int,string>> */
    private array $samples = [];

    /**
     * @param array<string,mixed> $data
     */
    public function record(string $reason, array $data = []): void
    {
        $this->counts[$reason] = ($this->counts[$reason] ?? 0) + 1;

        $title = $data['title'] ?? null;
        if (is_string($title) && $title !== '' && count($this->samples[$reason] ?? []) < self::MAX_SAMPLES) {
            $this->samples[$reason][] = mb_substr($title, 0, 90);
        }
    }

    /**
     * Até MAX_SAMPLES títulos ignorados por motivo, para auditar se a regra acerta.
     *
     * @return array<string,array<int,string>>
     */
    public function samples(): array
    {
        return $this->samples;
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
