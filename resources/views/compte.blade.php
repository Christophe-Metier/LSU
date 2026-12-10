@extends('layouts.app')

@section('title', 'Mon compte — LSU')

@section('content')
<main class="page">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <h1>Mon compte</h1>
    <p class="subtitle">
        {{ $user->email }} ·
        @switch($role)
            @case('particulier') Particulier @break
            @case('organisation') Organisation @break
            @case('administrateur') Administrateur @break
            @default Compte sans profil
        @endswitch
    </p>

    <div class="card">
        @if ($role === 'particulier')
            @php($p = $user->particulier)
            <p><strong>{{ $p->particulier_prenom }} {{ $p->particulier_nom }}</strong></p>
            <p>Téléphone : {{ $p->particulier_telephone }}</p>
            <p>{{ $p->particulier_recherche ? 'Cherche à adopter un animal' : 'Ne cherche pas à adopter pour le moment' }}</p>
            @php($adresse = $p->adresses->first())
        @elseif ($role === 'organisation')
            @php($o = $user->organisation)
            <p><strong>{{ $o->organisation_nom }}</strong> — {{ $o->typeOrganisation->type_organisation_nom }}</p>
            <p>Téléphone : {{ $o->organisation_telephone }}</p>
            @php($adresse = $o->adresses->first())
        @elseif ($role === 'administrateur')
            <p>Tu as les droits d'administration.</p>
        @endif

        @isset($adresse)
            <p style="margin-top: 12px;">
                {{ trim($adresse->adresse_numero.' '.$adresse->adresse_rue) }}@if($adresse->adresse_rue), @endif
                {{ $adresse->adresse_code_postal }} {{ $adresse->adresse_ville }}, {{ $adresse->adresse_pays }}
            </p>
        @endisset
    </div>
</main>
@endsection
