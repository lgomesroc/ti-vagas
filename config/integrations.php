<?php

use App\Integrations\GitHub\GitHubProjectsProvider;

return [

    // Trello e Jira entram aqui como novas implementações de TaskBoardProvider.
    'providers' => [
        'github' => GitHubProjectsProvider::class,
    ],

    'github' => [
        // A mesma URL de callback é cadastrada nas duas aplicações. Vazio = rota da aplicação.
        'redirect_uri' => env('GITHUB_REDIRECT_URI'),

        // OAuth App: Projects de contas pessoais e de organizações.
        'oauth_app' => [
            'client_id' => env('GITHUB_OAUTH_CLIENT_ID'),
            'client_secret' => env('GITHUB_OAUTH_CLIENT_SECRET'),
            // project: ler e escrever Projects. read:org: listar as organizações.
            // Nenhum dos dois dá acesso a código de repositórios.
            'scopes' => 'project read:org',
        ],

        // GitHub App (User Authorization Flow): apenas organizações.
        'github_app' => [
            'client_id' => env('GITHUB_APP_CLIENT_ID'),
            'client_secret' => env('GITHUB_APP_CLIENT_SECRET'),
            'slug' => env('GITHUB_APP_SLUG'),
        ],

        // Intervalo entre mutations, recomendado pelo GitHub.
        'mutation_delay_ms' => (int) env('GITHUB_MUTATION_DELAY_MS', 1000),
    ],

];
