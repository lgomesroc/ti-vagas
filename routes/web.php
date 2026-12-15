<?php

use App\Http\Controllers\LocationRefreshController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\VacancyController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/boas-vindas', [WelcomeController::class, 'show'])
    ->name('welcome');

Route::post('/boas-vindas/aceitar', [WelcomeController::class, 'accept'])
    ->middleware('throttle:welcome')
    ->name('welcome.accept');

Route::post('/cookies/aceitar', [WelcomeController::class, 'acknowledgeCookies'])
    ->middleware('throttle:welcome')
    ->name('cookies.acknowledge');

Route::middleware('welcome.accepted')->group(function (): void {
    // A região vem só da sessão: parâmetros de localização na URL, no corpo
    // ou em cookies são removidos e registrados (location.overrides).
    Route::get('/', [VacancyController::class, 'index'])
        ->middleware('location.overrides')
        ->name('vacancies.index');

    Route::get('/vagas/{vacancy}', [VacancyController::class, 'show'])
        ->middleware('location.overrides')
        ->name('vacancies.show');

    Route::post('/notificacoes/inscricao', [PushSubscriptionController::class, 'store'])
        ->middleware(['throttle:push', 'location.overrides'])
        ->name('push.subscribe');

    Route::delete('/notificacoes/inscricao', [PushSubscriptionController::class, 'destroy'])
        ->middleware('throttle:push')
        ->name('push.unsubscribe');

    Route::post('/localizacao/atualizar', [LocationRefreshController::class, 'refresh'])
        ->middleware(['throttle:6,1', 'location.overrides:coordinates'])
        ->name('location.refresh');

    // Permissão bloqueada ou revogada no navegador: volta ao modo limitado.
    Route::post('/localizacao/desativar', [LocationRefreshController::class, 'disable'])
        ->middleware(['throttle:12,1', 'location.overrides'])
        ->name('location.disable');

    // Contas, candidaturas (Kanban) e integrações externas.
    require __DIR__.'/applications.php';
});
