
@extends('layouts.app')

@section('title', 'TI Vagas | Oportunidades em Tecnologia')

@section('description', 'Encontre vagas júnior em desenvolvimento, suporte técnico e infraestrutura.')

@section('content')

<section class="hero">
    <div class="container">
        <h1>Encontre sua próxima oportunidade em TI</h1>

        <p>
            Vagas de desenvolvimento, suporte técnico e infraestrutura.
        </p>

        <form
            action="{{ route('vacancies.index') }}"
            method="GET"
            class="search-form"
        >
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cargo, empresa ou localização"
                aria-label="Pesquisar oportunidades"
            >

            <button type="submit" class="button">
                Pesquisar vagas
            </button>
        </form>
    </div>
</section>

<main class="main">
    <div class="container">

        @include('partials.terms-notice')

        @if ($search !== '' || $companyFilter !== '')
            <span hidden data-ti-view="search_filter" data-has-search="{{ $search !== '' ? 'sim' : 'nao' }}" data-has-company="{{ $companyFilter !== '' ? 'sim' : 'nao' }}"></span>
        @endif

        {{-- O script de localização só existe depois do aceite. --}}
        @if (($locationMode ?? 'limited') !== 'available' && \App\Http\Middleware\EnsureWelcomeAccepted::isAccepted(request()))
            <div class="welcome-information" role="status">
                <h3>Localização não ativada</h3>
                <p>
                    Não tentamos adivinhar onde você está. Por enquanto, você verá
                    somente vagas remotas nacionais.
                </p>
                <p>
                    <a href="#" data-location-request>Ativar localização</a>
                    para visualizar também oportunidades presenciais, híbridas ou sem modalidade informada da sua região.
                    Se o navegador estiver bloqueando a localização deste site, libere-a
                    nas configurações do navegador.
                </p>
            </div>
        @endif

        <div class="section-heading">
            @if ($search !== '')
                <h2>Resultados da pesquisa</h2>

                <p>
                    Oportunidades correspondentes à pesquisa "{{ $search }}".
                </p>
            @else
                <h2>Oportunidades recentes</h2>

                <p>
                    Confira as oportunidades disponíveis na área de tecnologia.
                </p>
            @endif
        </div>

        @if ($vacancies->isNotEmpty())

            <div class="vacancy-list">

                @foreach ($vacancies as $vacancy)

                    <article class="vacancy-card">

                        <h3>
                            <a href="{{ route('vacancies.show', $vacancy) }}">
                                {{ $vacancy->title }}
                            </a>
                        </h3>

                        <div class="company">
                            {{ $vacancy->company }}
                        </div>

                        <div class="vacancy-meta">

                            @if ($vacancy->location)
                                <span>{{ $vacancy->location }}</span>
                            @endif

                            <span>
                                {{ $vacancy->display_work_model ?? 'Não informado' }}
                            </span>

                            <span>
                                @if ($vacancy->display_age_days === 0)
                                    Publicada hoje
                                @else
                                    Publicada há {{ $vacancy->display_age_days }} {{ $vacancy->display_age_days === 1 ? 'dia' : 'dias' }}
                                @endif
                            </span>

                        </div>


                    </article>

                    @if ($loop->iteration % 4 === 0 && !$loop->last)

                        <aside
                            class="ad-slot"
                            aria-label="Espaço publicitário"
                        >
                            <span class="ad-label">Publicidade</span>

                            <div class="ad-placeholder">
                                Espaço reservado para publicidade relacionada
                                à carreira, educação, tecnologia e serviços.
                            </div>
                        </aside>

                    @endif

                @endforeach

            </div>

            <div class="pagination">
                {{ $vacancies->links() }}
            </div>

        @else

            <div class="empty-state">
                <h3>Nenhuma oportunidade encontrada.</h3>

                <p>
                    Tente pesquisar usando outro cargo, empresa ou localização.
                </p>
            </div>

        @endif


    </div>
</main>


<section class="container external-sources" aria-labelledby="manual-company-sources-title">
    <div class="section-heading">
        <h2 id="manual-company-sources-title">Outras empresas para acompanhar</h2>
        <p>Links diretos para oportunidades que ainda não possuem coleta automática no TI Vagas. Confira a vaga e candidate-se no portal de origem.</p>
    </div>

    <div class="external-source-list">
        <article class="vacancy-card">
            <h3>Grupo Travelex Confidence</h3>
            <p>Oportunidades publicadas no portal de recrutamento do Grupo, vinculado à 99jobs. Consulta manual; as vagas não são importadas automaticamente.</p>
            <a href="https://www.99jobs.com/grupo-travelex-confidence/jobs" target="_blank" rel="noopener noreferrer" class="button">Ver vagas no Grupo Travelex Confidence</a>
        </article>

        <article class="vacancy-card">
            <h3>KaBuM!</h3>
            <p>Oportunidades publicadas no mural da empresa na 99jobs. Consulta manual; as vagas não são importadas automaticamente.</p>
            <a href="https://99jobs.com/kabum/jobs" target="_blank" rel="noopener noreferrer" class="button">Ver vagas no KaBuM!</a>
        </article>

        <article class="vacancy-card">
            <h3>Smart Fit</h3>
            <p>Oportunidades publicadas no portal do Grupo Smart Fit na 99jobs. Consulta manual; as vagas não são importadas automaticamente.</p>
            <a href="https://gruposmartfit.99jobs.com/vagas/grupo/smart-fit" target="_blank" rel="noopener noreferrer" class="button">Ver vagas na Smart Fit</a>
        </article>

        <article class="vacancy-card">
            <h3>Bio Ritmo</h3>
            <p>Oportunidades publicadas no portal do Grupo Smart Fit na 99jobs. Consulta manual; as vagas não são importadas automaticamente.</p>
            <a href="https://gruposmartfit.99jobs.com/vagas/grupo/bioritmo" target="_blank" rel="noopener noreferrer" class="button">Ver vagas na Bio Ritmo</a>
        </article>
    </div>
</section>

@endsection
