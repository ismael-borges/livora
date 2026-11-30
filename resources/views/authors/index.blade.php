@extends('layouts.app')

@section('title', 'Autores')

@section('content')
    <div class="page-header">
        <h1>Autores</h1>
        <a href="{{ route('authors.create') }}" class="btn btn-primary">Novo Autor</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Código</th>
                <th>Nome</th>
                <th>Livros</th>
                <th class="actions">Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($list->items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->booksCount }}</td>
                    <td class="actions">
                        <a href="{{ route('authors.edit', $item->id) }}" class="btn btn-small" title="Editar">
                            @include('icons.pencil')
                        </a>
                        <form method="POST" action="{{ route('authors.destroy', $item->id) }}" class="inline"
                              onsubmit="return confirm('Excluir este registro?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-small btn-danger" title="Excluir">
                                @include('icons.trash')
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">Nenhum registro encontrado.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $list->paginator->links('pagination.default') }}
@endsection
