@extends('layouts.app')

@section('title', 'Livros')

@section('content')
    <div class="page-header">
        <h1>Livros</h1>
        <a href="{{ route('books.create') }}" class="btn btn-primary">Novo Livro</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Código</th>
                <th>Título</th>
                <th>Editora</th>
                <th>Edição</th>
                <th>Ano</th>
                <th class="num">Valor</th>
                <th>Autores</th>
                <th>Assuntos</th>
                <th class="actions">Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($list->items as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->publisher }}</td>
                    <td>{{ $book->edition }}ª</td>
                    <td>{{ $book->publicationYear }}</td>
                    <td class="num">{{ $book->priceFormatted }}</td>
                    <td>{{ implode(', ', $book->authors) }}</td>
                    <td>{{ implode(', ', $book->subjects) }}</td>
                    <td class="actions">
                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-small btn-icon"
                            title="Visualizar" aria-label="Visualizar {{ $book->title }}">
                            @include('icons.eye-fill')
                        </a>
                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-small btn-icon"
                            title="Editar" aria-label="Editar {{ $book->title }}">
                            @include('icons.pencil')
                        </a>
                        <form method="POST" action="{{ route('books.destroy', $book->id) }}" class="inline"
                              onsubmit="return confirm('Excluir este livro?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-small btn-danger btn-icon" title="Excluir" aria-label="Excluir {{ $book->title }}">
                                @include('icons.trash')
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="empty">Nenhum livro cadastrado.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $list->paginator->links('pagination.default') }}
@endsection
