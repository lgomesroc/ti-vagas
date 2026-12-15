@extends('layouts.account')
@section('title', 'Entrar | TI Vagas')
@section('page')
<div class="panel narrow">
    <h1>Entrar</h1>
    <form method="post" action="{{ route('login') }}">
        @csrf
        <label class="field">E-mail <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
        <label class="field">Senha <input type="password" name="password" required autocomplete="current-password"></label>
        <label class="field"><input type="checkbox" name="remember" value="1"> Continuar conectado</label>
        <button type="submit" class="button">Entrar</button>
    </form>
    <p><a href="{{ route('register') }}">Criar conta</a> · <a href="{{ route('password.request') }}">Esqueci a senha</a></p>
</div>
@endsection
