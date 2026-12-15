@extends('layouts.account')
@section('title', 'Mapeamento de status | TI Vagas')
@section('page')
<h1>{{ $board->title }}</h1>
<p><a href="{{ $board->url }}" target="_blank" rel="noopener noreferrer">Abrir no GitHub</a> · <span class="muted">{{ $board->owner_login }} · {{ $board->is_public ? 'público' : 'privado' }}</span></p>

<div class="panel">
    <h2>Mapeamento de status</h2>
    @if (empty($board->status_options))
        <div class="notice warn">Este projeto não tem um campo “Status” de seleção única. Crie o campo no GitHub e clique em “Atualizar colunas”.</div>
    @else
        @if ($board->unmappedStatuses() !== [])
            <div class="notice warn">Sem opção equivalente para: {{ implode(', ', array_map(fn ($status) => $status->label(), $board->unmappedStatuses())) }}. Cartões movidos para essas etapas não mudam de coluna no GitHub.</div>
        @endif
        <form method="post" action="{{ route('integrations.boards.mapping', $board) }}">
            @csrf
            @method('put')
            @foreach ($statuses as $status)
                <label class="field narrow">{{ $status->label() }}
                    <select name="map[{{ $status->value }}]">
                        <option value="">— não sincronizar —</option>
                        @foreach ($board->status_options as $id => $name)
                            <option value="{{ $id }}" @selected($board->optionFor($status) === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </label>
            @endforeach
            <button type="submit" class="button">Salvar mapeamento</button>
        </form>
    @endif
    <p class="muted">O TI Vagas não altera as colunas de um projeto existente.</p>
</div>

<div class="row">
    <form method="post" action="{{ route('integrations.boards.refresh', $board) }}">
        @csrf
        <button type="submit" class="button secondary">Atualizar colunas</button>
    </form>
    <a class="button secondary" href="{{ route('integrations.boards.show', ['board' => $board, 'itens' => 1]) }}">Ver itens do projeto</a>
    <form method="post" action="{{ route('integrations.boards.destroy', $board) }}">
        @csrf
        @method('delete')
        <button type="submit" class="button danger">Remover do TI Vagas</button>
    </form>
</div>

@if ($itemsError)
    <div class="notice error" style="margin-top:14px">{{ $itemsError }}</div>
@elseif ($items !== null)
    <div class="panel" style="margin-top:14px">
        <h2>Itens ({{ count($items) }})</h2>
        <table class="simple">
            <tr><th>Título</th><th>Status</th></tr>
            @foreach ($items as $item)
                <tr><td>{{ $item['title'] }}</td><td>{{ $item['status'] ?? '—' }}</td></tr>
            @endforeach
        </table>
    </div>
@endif
@endsection
