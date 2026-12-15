@extends('layouts.account')
@section('title', 'Candidatura | TI Vagas')
@section('page')
<div class="panel">
    <h1>{{ $application->title }}</h1>
    <p class="company">{{ $application->company }} · {{ $application->status->label() }}</p>
    @if ($application->job_url && preg_match('#^https?://#i', $application->job_url))
        <a href="{{ \App\Support\OutboundLink::tag($application->job_url) }}" target="_blank" rel="noopener noreferrer">Abrir a vaga original</a>
    @endif
</div>

<div class="panel">
    <h2>Quadros externos</h2>
    <p class="muted">Nada é enviado sem você pedir. Depois de enviada, as mudanças feitas aqui atualizam o item no quadro; mudanças feitas no GitHub não voltam para o TI Vagas.</p>
    @foreach ($application->integrationItems as $item)
        <p>
            @if ($item->board)
                <a href="{{ $item->board->url }}" target="_blank" rel="noopener noreferrer">{{ $item->board->title }}</a>
            @else
                Quadro desconectado
            @endif
            —
            {{ ['pending' => 'Envio não concluído', 'synced' => 'Sincronizada', 'failed' => 'Falha na sincronização', 'unmapped' => 'Status sem equivalente', 'removed' => 'Removida no GitHub'][$item->sync_status] ?? $item->sync_status }}
            @if ($item->synced_at)
                <span class="muted">({{ $item->synced_at->timezone('America/Sao_Paulo')->format('d/m/Y H:i') }})</span>
            @endif
            @if ($item->last_error)
                <br><span class="muted">{{ $item->last_error }}</span>
            @endif
        </p>
    @endforeach

    @if ($boards->isEmpty())
        <p><a href="{{ route('integrations.index') }}">Conecte o GitHub e selecione um projeto</a> para enviar esta candidatura.</p>
    @else
        <form method="post" action="{{ route('applications.export', $application) }}" class="row">
            @csrf
            <label class="field">Enviar para
                <select name="board_id">
                    @foreach ($boards as $board)
                        <option value="{{ $board->id }}">{{ $board->title }} ({{ $board->owner_login }}){{ $board->is_public ? ' — público' : '' }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="button">Enviar ao GitHub Projects</button>
        </form>
    @endif

    @if ($application->integrationItems->whereNotNull('external_item_id')->isNotEmpty())
        <form method="post" action="{{ route('applications.resync', $application) }}">
            @csrf
            <button type="submit" class="button secondary">Sincronizar novamente</button>
        </form>
    @endif
</div>

<div class="panel">
    <h2>Dados da candidatura</h2>
    <form method="post" action="{{ route('applications.update', $application) }}">
        @csrf
        @method('put')
        @include('applications.fields')
        <button type="submit" class="button">Salvar</button>
    </form>
</div>

<form method="post" action="{{ route('applications.destroy', $application) }}" onsubmit="return confirm('Excluir esta candidatura do TI Vagas?')">
    @csrf
    @method('delete')
    <button type="submit" class="button danger">Excluir candidatura</button>
</form>
@endsection
