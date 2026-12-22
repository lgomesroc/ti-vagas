
@extends('layouts.app')

@section('title', $vacancy->title . ' | TI Vagas')

@section('description', 'Confira os detalhes da oportunidade de ' . $vacancy->title . ' na empresa ' . $vacancy->company . '.')

@section('content')

@php
    $termsAccepted = \App\Http\Middleware\EnsureWelcomeAccepted::isAccepted(request());
@endphp

<main class="main">
    <div class="container">

        <a href="{{ route('vacancies.index') }}" class="back-link">
            &larr; Voltar para as oportunidades
        </a>

        @include('partials.terms-notice', ['returnVacancy' => $vacancy->id])

        <article class="details-card" data-ti-view="view_vacancy" data-vacancy-id="{{ $vacancy->id }}" data-work-model="{{ $vacancy->display_work_model }}">

            <h1>{{ $vacancy->title }}</h1>

            <p class="company">
                {{ $vacancy->company }}
            </p>

            <div class="vacancy-meta">

                @if ($vacancy->location)
                    <span>{{ $vacancy->location }}</span>
                @endif

                <span>
                    {{ $vacancy->display_work_model ?? 'Não informado' }}
                </span>

                @if ($vacancy->employment_type)
                    <span>{{ $vacancy->employment_type }}</span>
                @endif

                @if ($vacancy->salary)
                    <span>{{ $vacancy->salary }}</span>
                @endif

            </div>

            <div class="vacancy-date">
                Publicada em:
                {{ $vacancy->original_published_at->format('d/m/Y') }}
                ·
                @if ($vacancy->display_age_days === 0)
                    publicada hoje
                @else
                    há {{ $vacancy->display_age_days }} {{ $vacancy->display_age_days === 1 ? 'dia' : 'dias' }}
                @endif
            </div>

            <aside
                class="ad-slot"
                aria-label="Espaço publicitário"
            >
                <span class="ad-label">Publicidade</span>

                <div class="ad-placeholder">
                    Espaço reservado para publicidade relacionada
                    à carreira, educação, tecnologia e serviços.
                </div>

                <p class="ad-continuation">
                    A descrição da vaga continua após o anúncio.
                </p>
            </aside>

            <section class="details-section">
                <h2>Descrição da oportunidade</h2>

                <div class="description-content">
                    {!! nl2br(e($vacancy->description)) !!}
                </div>
            </section>

            <div class="details-actions">
                @if ($termsAccepted)
                    @if ($vacancy->application_url)
                        @php
                            $applicationHost = strtolower((string) parse_url($vacancy->application_url, PHP_URL_HOST));
                            $isOriginalPost = $applicationHost === 'linkedin.com' || str_ends_with($applicationHost, '.linkedin.com');
                        @endphp
                        <a href="{{ \App\Support\OutboundLink::tag($vacancy->application_url) }}" target="_blank" rel="noopener noreferrer" class="button" data-ti-click="apply_click" data-vacancy-id="{{ $vacancy->id }}">
                            {{ $isOriginalPost ? 'Ver publicação original' : 'Candidatar-se na empresa' }}
                        </a>
                    @elseif ($vacancy->source_url)
                        <a href="{{ \App\Support\OutboundLink::tag($vacancy->source_url) }}" target="_blank" rel="noopener noreferrer" class="button" data-ti-click="apply_click" data-vacancy-id="{{ $vacancy->id }}">Ver publicação original</a>
                    @endif

                    @if ($vacancy->application_email)
                        <p class="vacancy-date">
                            Contato informado na publicação: {{ $vacancy->application_email }}
                            @if ($vacancy->application_subject)
                                <br>Assunto indicado: {{ $vacancy->application_subject }}
                            @endif
                        </p>
                    @endif
                @else
                    <a href="#aviso-termos" class="button">Aceite os termos para se candidatar</a>
                @endif

                <a href="{{ route('vacancies.index', ['company' => $vacancy->company]) }}" class="button">Ver outras vagas</a>

                @if ($termsAccepted)
                    <form method="post" action="{{ route('applications.from-vacancy', $vacancy) }}">
                        @csrf
                        <button type="submit" class="button">Acompanhar esta vaga</button>
                    </form>
                @endif
            </div>

            <p class="vacancy-date">O TI Vagas direciona você à página da vaga ou à publicação original. A candidatura acontece diretamente com a empresa ou recrutador.</p>

        </article>

    </div>
</main>

@endsection
