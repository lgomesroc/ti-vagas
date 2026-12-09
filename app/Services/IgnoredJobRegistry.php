<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Memória das vagas que uma fonte lista mas o TI Vagas descartou.
 *
 * Sem ela, uma fonte como a InHire baixa os detalhes de centenas de vagas
 * sênior/antigas a cada coleta só para descartá-las de novo.
 *
 * - Descartes dependentes de regra (filtro editorial, região, tecnologia) valem
 *   enquanto `rulesVersion()` não mudar e por no máximo RECHECK_DAYS dias, porque
 *   a descrição da vaga pode ser editada.
 * - Vaga publicada há mais de 60 dias nunca volta a ser elegível: é permanente.
 */
class IgnoredJobRegistry
{
    public const RECHECK_DAYS = 7;

    public const PERMANENT_REASONS = ['publication_older_than_60_days', 'older_than_60_days'];

    /** Motivos do importador que descrevem o conteúdo da vaga (e não uma falha). */
    public static function isRecordableImporterReason(string $reason): bool
    {
        return str_starts_with($reason, 'editorial_filter:')
            || in_array($reason, self::PERMANENT_REASONS, true);
    }

    /**
     * Muda sempre que o código dos filtros muda, invalidando descartes antigos.
     */
    public function rulesVersion(): string
    {
        $files = [
            app_path('Services/VacancyEditorialFilter.php'),
            app_path('Services/VacancyLocationFilter.php'),
            app_path('Sources/InhireSource.php'),
        ];

        $hash = '';
        foreach ($files as $file) {
            $hash .= is_file($file) ? md5_file($file) : '-';
        }

        return substr(md5($hash), 0, 20);
    }

    /**
     * IDs externos ainda válidos como "descartados" para a fonte.
     *
     * @return array<int,string>
     */
    public function ignoredExternalIds(string $source): array
    {
        if (!$this->available()) {
            return [];
        }

        return DB::table('ignored_source_jobs')
            ->where('source', $source)
            ->where(function ($query): void {
                $query->whereIn('reason', self::PERMANENT_REASONS)
                    ->orWhere(function ($query): void {
                        $query->where('rules_version', $this->rulesVersion())
                            ->where('seen_at', '>=', now()->subDays(self::RECHECK_DAYS));
                    });
            })
            ->pluck('external_id')
            ->map(static fn ($id): string => (string) $id)
            ->all();
    }

    public function record(string $source, string $externalId, string $reason): void
    {
        if ($externalId === '' || !$this->available()) {
            return;
        }

        try {
            DB::table('ignored_source_jobs')->upsert(
                [[
                    'source' => $source,
                    'external_id' => mb_substr($externalId, 0, 191),
                    'reason' => mb_substr($reason, 0, 120),
                    'rules_version' => $this->rulesVersion(),
                    'seen_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]],
                ['source', 'external_id'],
                ['reason', 'rules_version', 'seen_at', 'updated_at']
            );
        } catch (Throwable) {
            // Registrar o descarte é só otimização: nunca pode derrubar a coleta.
        }
    }

    private function available(): bool
    {
        try {
            return Schema::hasTable('ignored_source_jobs');
        } catch (Throwable) {
            return false;
        }
    }
}
