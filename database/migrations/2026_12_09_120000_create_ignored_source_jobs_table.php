<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Vagas que a fonte lista mas o TI Vagas descartou (filtros editoriais,
        // data antiga...). Guardar o descarte evita baixar a mesma vaga de novo
        // a cada coleta. `rules_version` invalida o registro quando os filtros mudam.
        Schema::create('ignored_source_jobs', function (Blueprint $table): void {
            $table->id();
            $table->string('source', 80);
            $table->string('external_id', 191);
            $table->string('reason', 120);
            $table->string('rules_version', 40);
            $table->timestamp('seen_at');
            $table->timestamps();

            $table->unique(['source', 'external_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ignored_source_jobs');
    }
};
