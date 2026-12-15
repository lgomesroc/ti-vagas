<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Bancos que executaram a versão com contas de usuário (user_id) das migrations
 * de candidaturas e integrações precisam do esquema atual (workspace_id).
 * Aquela versão nunca teve uso real, então as tabelas são recriadas.
 * Bancos novos já nascem no esquema atual e nada acontece aqui.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('job_applications') || ! Schema::hasColumn('job_applications', 'user_id')) {
            return;
        }

        foreach (['integration_logs', 'integration_items', 'integration_boards', 'integration_connections', 'job_applications'] as $table) {
            Schema::dropIfExists($table);
        }

        foreach (['2026_12_14_000001_create_job_applications_table.php', '2026_12_14_000002_create_integration_tables.php'] as $file) {
            (require __DIR__.'/'.$file)->up();
        }
    }

    public function down(): void
    {
        // Sem volta: o esquema anterior (contas de usuário) foi descontinuado.
    }
};
