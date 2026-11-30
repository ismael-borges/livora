@extends('layouts.app')

@section('title', $book->title)

@section('content')
    <div class="page-header">
        <h1>{{ $book->title }}</h1>
        <div>
            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-primary">Editar</a>
            <a href="{{ route('books.index') }}" class="btn">Voltar</a>
        </div>
    </div>

    <dl class="details">
        <dt>Código</dt><dd>{{ $book->id }}</dd>
        <dt>Editora</dt><dd>{{ $book->publisher }}</dd>
        <dt>Edição</dt><dd>{{ $book->edition }}ª</dd>
        <dt>Ano de publicação</dt><dd>{{ $book->publicationYear }}</dd>
        <dt>Valor</dt><dd>{{ $book->priceFormatted }}</dd>
        <dt>Autores</dt><dd>{{ implode(', ', $book->authors) ?: '-' }}</dd>
        <dt>Assuntos</dt><dd>{{ implode(', ', $book->subjects) ?: '-' }}</dd>
    </dl>
@endsection
