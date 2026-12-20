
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

        @if ($search !== '' || $companyFilter !== '')
            <span hidden data-ti-view="search_filter" data-has-search="{{ $search !== '' ? 'sim' : 'nao' }}" data-has-company="{{ $companyFilter !== '' ? 'sim' : 'nao' }}"></span>
        @endif

        @if (($locationMode ?? 'limited') !== 'available')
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


        <section class="external-sources" aria-labelledby="external-sources-title">
            <div class="section-heading">
                <h2 id="external-sources-title">Mais lugares para encontrar vagas</h2>
                <p>Consulte também plataformas externas. A candidatura e a disponibilidade são verificadas diretamente no site de origem.</p>
            </div>

            <div class="external-source-list">
                <article class="vacancy-card">
                    <h3>99jobs</h3>
                    <p>Portal de oportunidades de diferentes empresas. Pesquise vagas de tecnologia e confira os requisitos no anúncio original.</p>
                    <a href="https://www.99jobs.com/opportunities/search" target="_blank" rel="noopener noreferrer" class="button">Buscar vagas na 99jobs</a>
                </article>

                <article class="vacancy-card">
                    <h3>Eleven — ATS da 99jobs</h3>
                    <p>Plataforma de recrutamento utilizada por empresas para publicar oportunidades e administrar processos seletivos. Não é um mural independente de vagas.</p>
                    <a href="https://eleven.99jobs.com/" target="_blank" rel="noopener noreferrer" class="button">Conhecer a Eleven</a>
                </article>

                <article class="vacancy-card">
                    <h3>Curriculum.com.br</h3>
                    <p>Agregador de oportunidades que reúne vagas próprias e de outras fontes. Aplique os filtros e confira a origem de cada anúncio antes de se candidatar.</p>
                    <a href="https://www.curriculum.com.br/vagas" target="_blank" rel="noopener noreferrer" class="button">Buscar vagas na Curriculum</a>
                </article>
            </div>
        </section>                </article>
                    <h3>Foursys — Fourtalent</h3>
                    <p>Portal oficial de carreiras da Foursys. Consulte as vagas disponíveis e os processos seletivos diretamente na empresa.</p>
                    <a href="https://foursys.com.br/carreiras" target="_blank" rel="noopener noreferrer" class="button">Ver carreiras na Foursys</a>
                </article>

                <article class="vacancy-card">
                    <h3>Curriculum.com.br</h3>
                    <p>Agregador de oportunidades de diferentes fontes, com filtros por cargo e localização. Confira a vaga original antes de se candidatar.</p>
                    <a href="https://www.curriculum.com.br/vagas" target="_blank" rel="noopener noreferrer" class="button">Buscar vagas na Curriculum</a>
                </article>
            </div>
        </section>

    </div>
</main>

@endsection
