@extends('layouts.app')

@section('title', 'Novo Assunto')

@section('content')
    <h1>Novo Assunto</h1>

    <form method="POST" action="{{ route('subjects.store') }}" class="form">
        @include('subjects._form', ['subject' => null])
    </form>
@endsection
