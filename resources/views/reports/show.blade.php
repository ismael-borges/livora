@extends('layouts.app')

@section('title', 'Relatório #'.$report->id)

@section('content')
    <h1>Relatório #{{ $report->id }}</h1>

    <div id="report-box" class="report-box"
         data-status-url="{{ route('reports.status', $report->id) }}"
         data-finished="{{ $report->isFinished() ? '1' : '0' }}">

        <p>Status: <strong id="report-status">{{ $report->statusLabel }}</strong></p>

        <div class="progress">
            <div id="report-bar" class="progress-bar" style="width: {{ $report->progress }}%">{{ $report->progress }}%</div>
        </div>

        <p id="report-error" class="field-error" @if (! $report->errorMessage) hidden @endif>{{ $report->errorMessage }}</p>

        <p id="report-link-box" @if (! $report->filePath) hidden @endif>
            <a id="report-link" class="btn btn-primary" target="_blank"
               href="{{ $report->filePath ? asset($report->filePath) : '#' }}">Abrir relatório</a>
        </p>
    </div>

    <p><a href="{{ route('reports.index') }}">&laquo; Voltar para a lista</a></p>

    <script src="{{ asset('js/report-progress.js') }}"></script>
@endsection
