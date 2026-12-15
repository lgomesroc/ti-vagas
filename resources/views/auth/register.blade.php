@extends('layouts.account')
@section('title', 'Criar conta | TI Vagas')
@section('page')
<div class="panel narrow">
    <h1>Criar conta</h1>
    <p class="muted">Usada somente para acompanhar suas candidaturas. Guardamos nome, e-mail, senha cifrada e o que você registrar. O TI Vagas não recebe currículos.</p>
    <form method="post" action="{{ route('register') }}">
        @csrf
        <label class="field">Nome <input name="name" value="{{ old('name') }}" required autocomplete="name"></label>
        <label class="field">E-mail <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
        <label class="field">Senha (mínimo de 8 caracteres) <input type="password" name="password" required autocomplete="new-password"></label>
        <label class="field">Repita a senha <input type="password" name="password_confirmation" required autocomplete="new-password"></label>
        <button type="submit" class="button">Criar conta</button>
    </form>
    <p><a href="{{ route('login') }}">Já tenho conta</a></p>
</div>
@endsection
