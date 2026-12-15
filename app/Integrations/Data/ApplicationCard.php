<?php

namespace App\Integrations\Data;

use App\Models\JobApplication;

/** Representação da candidatura enviada a qualquer quadro externo. */
final readonly class ApplicationCard
{
    public function __construct(
        public string $title,
        public string $body,
        public string $referenceUrl,
    ) {}

    public static function fromApplication(JobApplication $application): self
    {
        $lines = [
            '**Empresa:** '.self::clean($application->company),
            '**Cargo:** '.self::clean($application->title),
            '**Link original da vaga:** '.($application->job_url ?: 'Não informado'),
            '**Fonte da oportunidade:** '.self::clean($application->source ?: 'Não informada'),
            '**Adicionada em:** '.$application->created_at->timezone('America/Sao_Paulo')->format('d/m/Y'),
        ];

        if ($application->applied_at !== null) {
            $lines[] = '**Data da candidatura:** '.$application->applied_at->format('d/m/Y');
        }

        if (filled($application->salary)) {
            $lines[] = '**Salário:** '.self::clean($application->salary);
        }

        if (filled($application->notes)) {
            $lines[] = "\n**Observações:**\n\n".$application->notes;
        }

        $lines[] = "\n**No TI Vagas:** ".$application->referenceUrl();

        return new self(
            title: mb_substr(self::clean($application->company).' — '.self::clean($application->title), 0, 250),
            body: implode("\n", $lines),
            referenceUrl: $application->referenceUrl(),
        );
    }

    /** Texto vindo de anúncios coletados não pode mencionar pessoas nem quebrar linhas. */
    private static function clean(string $value): string
    {
        return trim(str_replace('@', "@\u{200B}", preg_replace('/\s+/u', ' ', $value) ?? $value));
    }
}
