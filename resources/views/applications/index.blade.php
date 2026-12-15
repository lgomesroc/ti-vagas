@extends('layouts.account')
@section('title', 'Minhas candidaturas | TI Vagas')
@section('page')
<div class="row" style="margin-bottom:14px">
    <h1 style="margin:0">Minhas candidaturas</h1>
    <a href="{{ route('applications.create') }}" class="button" style="margin-left:auto">Registrar vaga de fora do portal</a>
</div>

<div class="kanban">
    @foreach ($columns as $column)
        <section class="kanban-column" data-status="{{ $column->value }}">
            <h2>{{ $column->label() }} ({{ count($applications[$column->value] ?? []) }})</h2>
            @foreach ($applications[$column->value] ?? [] as $application)
                <article class="kanban-card" draggable="true" data-card="{{ $application->reference }}">
                    <a href="{{ route('applications.show', $application) }}"><strong>{{ $application->title }}</strong></a>
                    <div>{{ $application->company }}</div>
                    @if ($application->integrationItems->whereNotNull('external_item_id')->isNotEmpty())
                        <div class="muted">
                            {{ $application->integrationItems->contains(fn ($item) => in_array($item->sync_status, ['failed', 'unmapped'])) ? 'Sincronização pendente' : 'Enviada ao GitHub' }}
                        </div>
                    @endif
                    <form method="post" action="{{ route('applications.move', $application) }}">
                        @csrf
                        @method('patch')
                        <select name="status" aria-label="Mover {{ $application->title }} para" onchange="this.form.requestSubmit()">
                            @foreach ($columns as $option)
                                <option value="{{ $option->value }}" @selected($option === $application->status)>{{ $option->label() }}</option>
                            @endforeach
                        </select>
                        <noscript><button type="submit" class="button">Mover</button></noscript>
                    </form>
                </article>
            @endforeach
        </section>
    @endforeach
</div>

<details class="panel">
    <summary>Excluir minha conta</summary>
    <p class="muted">Apaga a conta, as candidaturas e os vínculos, e revoga o acesso ao GitHub. Os itens já criados nos seus projetos continuam lá.</p>
    <form method="post" action="{{ route('account.destroy') }}">
        @csrf
        @method('delete')
        <label class="field narrow">Confirme sua senha <input type="password" name="password" required></label>
        <button type="submit" class="button danger">Excluir conta</button>
    </form>
</details>

<script>
    // Arrastar e soltar; o seletor de cada cartão continua funcionando no teclado e no celular.
    (function () {
        var dragged = null;
        document.querySelectorAll('[data-card]').forEach(function (card) {
            card.addEventListener('dragstart', function (event) {
                dragged = card;
                event.dataTransfer.setData('text/plain', card.dataset.card);
            });
        });
        document.querySelectorAll('[data-status]').forEach(function (column) {
            column.addEventListener('dragover', function (event) { event.preventDefault(); });
            column.addEventListener('drop', function (event) {
                event.preventDefault();
                if (!dragged || dragged.closest('[data-status]') === column) { return; }
                var select = dragged.querySelector('select');
                select.value = column.dataset.status;
                select.form.requestSubmit();
                dragged = null;
            });
        });
    })();
</script>
@endsection
