@extends('layouts.account')
@section('title', 'Recuperar senha | TI Vagas')
@section('page')
<div class="panel narrow">
    <h1>Recuperar senha</h1>
    <form method="post" action="{{ route('password.email') }}">
        @csrf
        <label class="field">E-mail <input type="email" name="email" required autocomplete="email"></label>
        <button type="submit" class="button">Enviar link</button>
    </form>
</div>
@endsection
