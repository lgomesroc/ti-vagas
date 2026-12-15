<?php

use App\Http\Controllers\Integrations\GitHubAuthController;
use App\Http\Controllers\Integrations\IntegrationController;
use App\Http\Controllers\JobApplicationController;
use Illuminate\Support\Facades\Route;

// Sem contas: o navegador é identificado por um cookie anônimo (CurrentWorkspace).
Route::middleware('throttle:120,1,workspace')->group(function (): void {
    Route::controller(JobApplicationController::class)->name('applications.')->group(function (): void {
        Route::get('/candidaturas', 'index')->name('index');
        Route::get('/candidaturas/nova', 'create')->name('create');
        Route::post('/candidaturas', 'store')->name('store');
        Route::post('/vagas/{vacancy}/candidatura', 'storeFromVacancy')->name('from-vacancy');
        Route::get('/candidaturas/{application}', 'show')->whereUuid('application')->name('show');
        Route::put('/candidaturas/{application}', 'update')->whereUuid('application')->name('update');
        Route::patch('/candidaturas/{application}/status', 'move')->whereUuid('application')->name('move');
        Route::delete('/candidaturas/{application}', 'destroy')->whereUuid('application')->name('destroy');
        Route::post('/candidaturas/enviar-todas', 'exportAll')->name('export-all');
        Route::post('/candidaturas/{application}/enviar', 'export')->whereUuid('application')->name('export');
        Route::post('/candidaturas/{application}/sincronizar', 'resync')->whereUuid('application')->name('resync');
    });

    Route::prefix('integracoes')->name('integrations.')->group(function (): void {
        Route::get('/', [IntegrationController::class, 'index'])->name('index');
        Route::delete('/meus-dados', [IntegrationController::class, 'erase'])->name('erase');
        Route::post('/github/conectar', [GitHubAuthController::class, 'redirect'])->name('github.connect');
        Route::get('/github/callback', [GitHubAuthController::class, 'callback'])->name('github.callback');
        Route::delete('/conexoes/{connection}', [IntegrationController::class, 'disconnect'])->whereNumber('connection')->name('disconnect');
        Route::get('/conexoes/{connection}/projetos', [IntegrationController::class, 'remoteBoards'])->whereNumber('connection')->name('remote-boards');
        Route::post('/conexoes/{connection}/projetos', [IntegrationController::class, 'linkBoard'])->whereNumber('connection')->name('boards.link');
        Route::post('/conexoes/{connection}/projetos/novo', [IntegrationController::class, 'createBoard'])->whereNumber('connection')->name('boards.create');
        Route::get('/projetos/{board}', [IntegrationController::class, 'showBoard'])->whereNumber('board')->name('boards.show');
        Route::put('/projetos/{board}/mapeamento', [IntegrationController::class, 'updateMapping'])->whereNumber('board')->name('boards.mapping');
        Route::post('/projetos/{board}/atualizar', [IntegrationController::class, 'refreshBoard'])->whereNumber('board')->name('boards.refresh');
        Route::delete('/projetos/{board}', [IntegrationController::class, 'removeBoard'])->whereNumber('board')->name('boards.destroy');
    });
});
