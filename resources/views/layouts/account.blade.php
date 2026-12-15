@extends('layouts.app')

{{-- Sem medição nem anúncios: a URL pode conter token e a página, dados pessoais. --}}
@section('private-page', '1')

@section('content')
    @include('partials.account-ui')
    <main class="main">
        <div class="container">
            @auth
                <div class="row" style="margin-bottom:18px">
                    <a href="{{ route('applications.index') }}" class="back-link" style="margin:0">Kanban</a>
                    <a href="{{ route('integrations.index') }}" class="back-link" style="margin:0">Integrações</a>
                    <form method="post" action="{{ route('logout') }}" style="margin-left:auto">
                        @csrf
                        <button type="submit" class="button secondary">Sair</button>
                    </form>
                </div>
            @endauth
            @include('partials.flash')
            @yield('page')
        </div>
    </main>
@endsection
