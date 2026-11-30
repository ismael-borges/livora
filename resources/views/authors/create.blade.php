@extends('layouts.app')

@section('title', 'Novo Autor')

@section('content')
    <h1>Novo Autor</h1>

    <form method="POST" action="{{ route('authors.store') }}" class="form">
        @include('authors._form', ['author' => null])
    </form>
@endsection
