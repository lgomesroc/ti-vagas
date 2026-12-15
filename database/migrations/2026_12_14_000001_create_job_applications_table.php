<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table): void {
            $table->id();
            // Referência pública, usada no link gravado nos quadros externos.
            $table->uuid('reference')->unique();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            // A vaga pode expirar e ser apagada; a candidatura guarda a própria cópia.
            $table->foreignId('vacancy_id')->nullable()->constrained()->nullOnDelete();
            $table->string('company');
            $table->string('title');
            $table->text('job_url')->nullable();
            $table->string('source')->nullable();
            $table->string('salary')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('saved');
            $table->date('applied_at')->nullable();
            $table->timestamps();

            $table->unique(['workspace_id', 'vacancy_id']);
            $table->index(['workspace_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
