@extends('layouts.app')

@section('title', 'Relatório')

@section('content')
    <div class="page-header">
        <h1>Relatório de livros por autor</h1>
        <form method="POST" action="{{ route('reports.store') }}" class="inline">
            @csrf
            <button type="submit" class="btn btn-primary">Gerar novo relatório</button>
        </form>
    </div>

    <p class="muted">O relatório é gerado em segundo plano. Após clicar em gerar, acompanhe o progresso e abra o arquivo quando concluir.</p>

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Solicitado em</th>
                <th>Status</th>
                <th>Progresso</th>
                <th class="actions">Arquivo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reports as $report)
                <tr>
                    <td>{{ $report->id }}</td>
                    <td>{{ $report->createdAt }}</td>
                    <td><span class="badge badge-{{ $report->status }}">{{ $report->statusLabel }}</span></td>
                    <td>{{ $report->progress }}%</td>
                    <td class="actions">
                        @if ($report->filePath)
                            <a href="{{ asset($report->filePath) }}" target="_blank" class="btn btn-small">
                                @include('icons.document')
                            </a>
                        @elseif (! $report->isFinished())
                            <a href="{{ route('reports.show', $report->id) }}" class="btn btn-small">
                                @include('icons.queue-list')
                            </a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">Nenhum relatório gerado ainda.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
