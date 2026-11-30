@extends('layouts.app')

@section('title', 'Editar Autor')

@section('content')
    <h1>Editar Autor #{{ $author->id }}</h1>

    <form method="POST" action="{{ route('authors.update', $author->id) }}" class="form">
        @method('PUT')
        @include('authors._form', ['author' => $author])
    </form>
@endsection
