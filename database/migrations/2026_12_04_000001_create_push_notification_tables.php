<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('push_subscriptions', function (Blueprint $table): void {
            $table->id();
            // Os três campos do navegador são gravados criptografados (APP_KEY).
            $table->string('endpoint_hash', 64)->unique();
            $table->text('endpoint');
            $table->text('public_key');
            $table->text('auth_token');
            // Somente o município (IBGE); coordenadas e IP não são gravados.
            $table->string('ibge_municipality_code', 10)->nullable();
            $table->timestamp('location_confirmed_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('last_notified_at')->nullable();
            $table->unsignedSmallInteger('failure_count')->default(0);
            $table->timestamps();
        });

        // Uma linha por vaga já avisada a um aparelho: impede duplicidade.
        Schema::create('push_deliveries', function (Blueprint $table): void {
            $table->foreignId('push_subscription_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vacancy_id')->constrained('vacancies')->cascadeOnDelete();
            $table->timestamp('created_at');
            $table->primary(['push_subscription_id', 'vacancy_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('push_deliveries');
        Schema::dropIfExists('push_subscriptions');
    }
};
