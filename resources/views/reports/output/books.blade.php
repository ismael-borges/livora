<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de livros por autor</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: 'DejaVu Sans', sans-serif; color: #222; font-size: 11px; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        .meta { color: #666; margin-bottom: 24px; }
        .author { margin-bottom: 28px; page-break-inside: avoid; }
        .author h2 { font-size: 16px; background: #e8eef7; padding: 8px 10px; margin: 0; border-left: 4px solid #2b5797; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #ddd; padding: 6px 10px; text-align: left; }
        th { background: #f6f6f6; font-size: 12px; text-transform: uppercase; }
        td.num, th.num { text-align: right; }
        tfoot td { font-weight: bold; border-top: 2px solid #999; }
    </style>
</head>
<body>
    <h1>Relatório de livros por autor</h1>
    <p class="meta">Gerado em {{ $generatedAt }} &middot; {{ count($authors) }} autor(es) &middot; {{ $totalBooks }} livro(s)</p>

    @forelse ($authors as $author)
        <section class="author">
            <h2>{{ $author['name'] }}</h2>
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Editora</th>
                        <th>Edição</th>
                        <th>Ano</th>
                        <th>Assuntos</th>
                        <th class="num">Valor</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($author['books'] as $book)
                        <tr>
                            <td>{{ $book['title'] }}</td>
                            <td>{{ $book['publisher'] }}</td>
                            <td>{{ $book['edition'] }}ª</td>
                            <td>{{ $book['year'] }}</td>
                            <td>{{ implode(', ', $book['subjects']) ?: '-' }}</td>
                            <td class="num">{{ $book['priceFormatted'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5">{{ $author['totalBooks'] }} livro(s)</td>
                        <td class="num">{{ $author['totalFormatted'] }}</td>
                    </tr>
                </tfoot>
            </table>
        </section>
    @empty
        <p>Nenhum livro cadastrado.</p>
    @endforelse
</body>
</html>
