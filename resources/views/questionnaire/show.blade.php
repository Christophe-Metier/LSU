@extends('layouts.app')

{{-- Version page entière, utilisée si JavaScript est désactivé. --}}

@section('title', 'Quelle espèce vous correspond ? — LSU')

@section('content')
<main class="page" style="max-width: 720px;">
    @include('questionnaire._form')
</main>
@endsection

@push('scripts')
<script>window.LsuQuiz.init(document.querySelector('.quiz-form'));</script>
@endpush
