<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Espaço anônimo, preso ao navegador por um cookie. Sem nome, e-mail ou senha.
        Schema::create('workspaces', function (Blueprint $table): void {
            $table->id();
            // Só o hash do segredo do cookie fica no banco.
            $table->string('token_hash', 64)->unique();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workspaces');
    }
};
