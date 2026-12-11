@extends('layouts.app')

@section('title', 'Connexion — LSU')

@section('content')
<main class="page">
    <h1>Connexion</h1>
    <p class="subtitle">Content de te revoir.</p>

    <div class="card">
        @if (session()->has(\App\Http\Controllers\QuestionnaireController::SESSION))
        <div class="alert alert-success">Plus qu'une étape : ton résultat au questionnaire t'attend juste après.</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
            </div>

            <div class="field">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>

            <div class="field">
                <label class="check"><input type="checkbox" name="remember" value="1"> Se souvenir de moi</label>
            </div>

            <button type="submit" class="btn btn-block">Se connecter</button>
        </form>
    </div>

    <p class="muted">Pas encore de compte ? <a href="{{ route('register') }}">Inscris-toi</a></p>
</main>
@endsection
