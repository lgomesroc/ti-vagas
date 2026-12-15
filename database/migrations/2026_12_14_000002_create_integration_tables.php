<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Contas externas conectadas (GitHub hoje; Trello e Jira usarão a mesma tabela).
        Schema::create('integration_connections', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->string('provider', 30);
            $table->string('auth_type', 30);
            $table->string('external_user_id');
            $table->string('external_login');
            $table->text('access_token');
            $table->text('refresh_token')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('refresh_expires_at')->nullable();
            $table->string('scopes')->nullable();
            $table->boolean('needs_reauthorization')->default(false);
            $table->timestamps();

            $table->unique(['workspace_id', 'provider', 'auth_type']);
        });

        // Quadros externos que o usuário escolheu (no GitHub, um Project v2).
        Schema::create('integration_boards', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('integration_connection_id')->constrained()->cascadeOnDelete();
            $table->string('external_id');
            $table->string('title');
            $table->text('url')->nullable();
            $table->string('owner_login');
            $table->boolean('is_public')->default(false);
            $table->string('status_field_id')->nullable();
            $table->json('status_options')->nullable();
            $table->json('status_map')->nullable();
            $table->timestamps();

            $table->unique(['integration_connection_id', 'external_id']);
        });

        // Uma candidatura enviada a um quadro. Não depende da conexão: o vínculo
        // sobrevive à desconexão e evita duplicar o item ao reconectar.
        Schema::create('integration_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('job_application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('integration_board_id')->nullable()->constrained()->nullOnDelete();
            $table->string('provider', 30);
            $table->string('external_board_id');
            $table->string('external_item_id')->nullable();
            $table->string('external_content_id')->nullable();
            $table->string('sync_status', 20)->default('pending');
            $table->text('last_error')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->unique(['job_application_id', 'provider', 'external_board_id'], 'integration_items_unique_board');
        });

        Schema::create('integration_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_application_id')->nullable()->constrained()->nullOnDelete();
            $table->string('provider', 30);
            $table->string('action', 40);
            $table->boolean('successful');
            $table->text('message')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['workspace_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('integration_logs');
        Schema::dropIfExists('integration_items');
        Schema::dropIfExists('integration_boards');
        Schema::dropIfExists('integration_connections');
    }
};
