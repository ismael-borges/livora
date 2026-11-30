@extends('layouts.app')

@section('title', 'Editar Livro')

@section('content')
    <h1>Editar Livro #{{ $book->id }}</h1>

    <form method="POST" action="{{ route('books.update', $book->id) }}" class="form">
        @method('PUT')
        @include('books._form', ['book' => $book])
    </form>
@endsection
