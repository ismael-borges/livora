@extends('layouts.app')

@section('title', 'Novo Livro')

@section('content')
    <h1>Novo Livro</h1>

    <form method="POST" action="{{ route('books.store') }}" class="form">
        @include('books._form', ['book' => null])
    </form>
@endsection
