@extends('layouts.account')
@section('title', 'Projetos do GitHub | TI Vagas')
@section('page')
<h1>Projetos de {{ $connection->external_login }}</h1>
@foreach ($warnings as $warning)
    <div class="notice warn">{{ $warning }}</div>
@endforeach

<div class="panel">
    <h2>Usar um projeto existente</h2>
    @forelse ($boards as $board)
        <form method="post" action="{{ route('integrations.boards.link', $connection) }}" class="row" style="margin-bottom:12px">
            @csrf
            <input type="hidden" name="external_id" value="{{ $board->id }}">
            <span><strong>{{ $board->title }}</strong> <span class="muted">{{ $board->ownerLogin }} · {{ $board->isPublic ? 'público' : 'privado' }}</span></span>
            @if (! $board->canUpdate)
                <span class="muted">somente leitura</span>
            @else
                @if ($board->isPublic)
                    <label class="muted"><input type="checkbox" name="confirm_public" value="1"> Sei que os dados ficarão públicos</label>
                @endif
                <button type="submit" class="button">{{ in_array($board->id, $linked) ? 'Selecionado · atualizar' : 'Selecionar' }}</button>
            @endif
        </form>
    @empty
        <p class="muted">Nenhum projeto aberto encontrado.</p>
    @endforelse
</div>

@if ($owners !== [])
    <div class="panel">
        <h2>Criar um projeto novo (opcional)</h2>
        <form method="post" action="{{ route('integrations.boards.create', $connection) }}">
            @csrf
            <label class="field">Onde criar
                <select name="owner_id">
                    @foreach ($owners as $owner)
                        <option value="{{ $owner->id }}">{{ $owner->login }}{{ $owner->isOrganization ? ' (organização)' : '' }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field">Nome <input name="title" value="Minhas Candidaturas — TI Vagas" maxlength="100" required></label>
            <p class="muted">A coluna Status do novo projeto recebe as etapas do Kanban do TI Vagas.</p>
            <button type="submit" class="button">Criar projeto</button>
        </form>
    </div>
@endif
@endsection
