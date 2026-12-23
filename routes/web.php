<?php

use App\Http\Controllers\LocationRefreshController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\VacancyController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::get('/boas-vindas', [WelcomeController::class, 'show'])
    ->name('welcome');

Route::post('/boas-vindas/aceitar', [WelcomeController::class, 'accept'])
    ->middleware('throttle:welcome')
    ->name('welcome.accept');

Route::post('/cookies/aceitar', [WelcomeController::class, 'acknowledgeCookies'])
    ->middleware('throttle:welcome')
    ->name('cookies.acknowledge');

// Sitemap para os buscadores: sem aceite de termos e sem sessão nem cookies.
Route::controller(SitemapController::class)
    ->middleware('throttle:60,1,sitemap')
    ->withoutMiddleware([
        StartSession::class,
        ShareErrorsFromSession::class,
        PreventRequestForgery::class,
        AddQueuedCookiesToResponse::class,
    ])
    ->group(function (): void {
        Route::get('/sitemap.xml', 'index')->name('sitemap.index');
        Route::get('/sitemaps/{page}.xml', 'page')->where('page', '[1-9][0-9]{0,4}')->name('sitemap.page');
    });

// Leitura pública das vagas (visitantes e buscadores): não exige aceite. O
// aviso de termos aparece na própria página e as ações continuam protegidas.
Route::middleware('welcome.accepted:optional')->group(function (): void {
    // A região vem só da sessão: parâmetros de localização na URL, no corpo
    // ou em cookies são removidos e registrados (location.overrides).
    Route::get('/', [VacancyController::class, 'index'])
        ->middleware('location.overrides')
        ->name('vacancies.index');

    Route::get('/vagas/{vacancy}', [VacancyController::class, 'show'])
        ->middleware('location.overrides')
        ->name('vacancies.show');
});

Route::middleware('welcome.accepted')->group(function (): void {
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
