@extends('layouts.account')
@section('title', 'Integrações | TI Vagas')
@section('page')
<h1>Integrações</h1>
<p class="muted">O Kanban do TI Vagas funciona sozinho. As integrações são opcionais.</p>

<div class="panel">
    <h2>GitHub Projects</h2>
    <p class="muted">O TI Vagas não pede acesso ao código dos seus repositórios.</p>

    @foreach ($connections as $connection)
        <div class="panel">
            <h3>{{ $connection->external_login }} — {{ $connection->auth_type === 'oauth_app' ? 'conta pessoal e organizações' : 'organizações (GitHub App)' }}</h3>
            @if ($connection->needs_reauthorization)
                <div class="notice warn">A autorização expirou ou foi revogada. Conecte novamente.</div>
            @endif
            <ul>
                @forelse ($connection->boards as $board)
                    <li><a href="{{ route('integrations.boards.show', $board) }}">{{ $board->title }}</a> <span class="muted">({{ $board->owner_login }})</span></li>
                @empty
                    <li class="muted">Nenhum projeto selecionado.</li>
                @endforelse
            </ul>
            <div class="row">
                @unless ($connection->needs_reauthorization)
                    <a class="button" href="{{ route('integrations.remote-boards', $connection) }}">Selecionar ou criar projeto</a>
                @endunless
                <form method="post" action="{{ route('integrations.disconnect', $connection) }}">
                    @csrf
                    @method('delete')
                    <button type="submit" class="button danger">Desconectar</button>
                </form>
            </div>
        </div>
    @endforeach

    <div class="row">
        @foreach ($githubTypes as $type)
            <form method="post" action="{{ route('integrations.github.connect') }}">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <button type="submit" class="button">{{ $type === 'oauth_app' ? 'Conectar conta pessoal e organizações' : 'Conectar organizações via GitHub App' }}</button>
            </form>
        @endforeach
    </div>
    @if ($githubTypes === [])
        <p class="muted">A integração com o GitHub ainda não foi configurada neste ambiente.</p>
    @endif
    @if (in_array('github_app', $githubTypes) && $githubAppSlug)
        <p class="muted">Para o GitHub App, <a href="https://github.com/apps/{{ $githubAppSlug }}/installations/new" target="_blank" rel="noopener noreferrer">instale a aplicação na organização</a>.</p>
    @endif
</div>

@if ($logs->isNotEmpty())
    <div class="panel">
        <h2>Operações recentes</h2>
        <table class="simple">
            @foreach ($logs as $log)
                <tr>
                    <td>{{ $log->created_at->timezone('America/Sao_Paulo')->format('d/m H:i') }}</td>
                    <td>{{ $log->action }}</td>
                    <td>{{ $log->successful ? 'ok' : 'falhou' }}</td>
                    <td class="muted">{{ $log->message }}</td>
                </tr>
            @endforeach
        </table>
    </div>
@endif
@endsection
