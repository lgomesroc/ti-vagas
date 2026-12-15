@extends('layouts.account')
@section('title', 'Nova senha | TI Vagas')
@section('page')
<div class="panel narrow">
    <h1>Nova senha</h1>
    <form method="post" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label class="field">E-mail <input type="email" name="email" value="{{ $email }}" required></label>
        <label class="field">Nova senha <input type="password" name="password" required autocomplete="new-password"></label>
        <label class="field">Repita a senha <input type="password" name="password_confirmation" required autocomplete="new-password"></label>
        <button type="submit" class="button">Alterar senha</button>
    </form>
</div>
@endsection
