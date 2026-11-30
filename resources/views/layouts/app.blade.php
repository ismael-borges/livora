<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Livraria') - Livora</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="container">
            <a href="{{ route('books.index') }}" class="brand">Livora</a>
            <nav>
                <a href="{{ route('books.index') }}" @class(['active' => request()->routeIs('books.*')])>Livros</a>
                <a href="{{ route('authors.index') }}" @class(['active' => request()->routeIs('authors.*')])>Autores</a>
                <a href="{{ route('subjects.index') }}" @class(['active' => request()->routeIs('subjects.*')])>Assuntos</a>
                <a href="{{ route('reports.index') }}" @class(['active' => request()->routeIs('reports.*')])>Relatório</a>
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">Existem campos com problemas. Corrija e tente novamente.</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
