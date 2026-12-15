@extends('layouts.account')
@section('title', 'Registrar candidatura | TI Vagas')
@section('page')
<div class="panel">
    <h1>Registrar candidatura</h1>
    <form method="post" action="{{ route('applications.store') }}">
        @csrf
        @include('applications.fields')
        <button type="submit" class="button">Registrar</button>
    </form>
</div>
@endsection
