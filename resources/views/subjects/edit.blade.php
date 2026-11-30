@extends('layouts.app')

@section('title', 'Editar Assunto')

@section('content')
    <h1>Editar Assunto #{{ $subject->id }}</h1>

    <form method="POST" action="{{ route('subjects.update', $subject->id) }}" class="form">
        @method('PUT')
        @include('subjects._form', ['subject' => $subject])
    </form>
@endsection
