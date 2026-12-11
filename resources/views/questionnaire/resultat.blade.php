@extends('layouts.app')

{{-- Version page entière, utilisée si JavaScript est désactivé. --}}

@section('title', 'Votre résultat — LSU')

@section('content')
<main class="page" style="max-width: 860px;">
    @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @include('questionnaire._resultat')
</main>
@endsection
