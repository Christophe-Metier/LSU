@extends('layouts.app')

@section('title', 'Inscription — LSU')

@php($type = old('type', 'particulier'))

@section('content')
<main class="page">
    <h1>Inscription</h1>
    <p class="subtitle">Crée ton compte en quelques questions.</p>

    <div class="card">
        @if (session()->has(\App\Http\Controllers\QuestionnaireController::SESSION))
        <div class="alert alert-success">Plus qu'une étape : ton résultat au questionnaire t'attend juste après.</div>
        @endif

        @if ($errors->any())
        <div class="alert alert-error">Certaines réponses sont à corriger.</div>
        @endif

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            {{-- 1. Type de compte : il décide des questions affichées --}}
            <fieldset>
                <legend>Tu es…</legend>
                <div class="choices">
                    <label class="choice">
                        <input type="radio" name="type" value="particulier" @checked($type==='particulier' )>
                        <span>Un particulier<small>Je cherche ou je propose un animal</small></span>
                    </label>
                    <label class="choice">
                        <input type="radio" name="type" value="organisation" @checked($type==='organisation' )>
                        <span>Une organisation<small>Refuge, association, fourrière…</small></span>
                    </label>
                </div>
                @error('type') <p class="error">{{ $message }}</p> @enderror
            </fieldset>

            {{-- 2a. Questions pour un particulier --}}
            <fieldset data-for="particulier" @if($type !=='particulier' ) hidden @endif>
                <legend>Tes informations</legend>
                <div class="row">
                    <div class="field">
                        <label for="particulier_prenom">Prénom</label>
                        <input type="text" id="particulier_prenom" name="particulier_prenom" value="{{ old('particulier_prenom') }}" maxlength="64" autocomplete="given-name">
                        @error('particulier_prenom') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="particulier_nom">Nom</label>
                        <input type="text" id="particulier_nom" name="particulier_nom" value="{{ old('particulier_nom') }}" maxlength="64" autocomplete="family-name">
                        @error('particulier_nom') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="field">
                    <label for="particulier_telephone">Téléphone</label>
                    <input type="tel" id="particulier_telephone" name="particulier_telephone" value="{{ old('particulier_telephone') }}" maxlength="20" autocomplete="tel">
                    @error('particulier_telephone') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <input type="hidden" name="particulier_recherche" value="0">
                    <label class="check">
                        <input type="checkbox" name="particulier_recherche" value="1" @checked(old('particulier_recherche'))>
                        Me recontacter pour adopter
                    </label>
                </div>
            </fieldset>

            {{-- 2b. Questions pour une organisation --}}
            <fieldset data-for="organisation" @if($type !=='organisation' ) hidden @endif>
                <legend>Ton organisation</legend>
                <div class="field">
                    <label for="organisation_nom">Nom de l'organisation</label>
                    <input type="text" id="organisation_nom" name="organisation_nom" value="{{ old('organisation_nom') }}" maxlength="128" autocomplete="organization">
                    @error('organisation_nom') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="type_organisation_id">Type d'organisation</label>
                    <select id="type_organisation_id" name="type_organisation_id">
                        <option value="">— Choisir —</option>
                        @foreach ($typesOrganisation as $typeOrga)
                        <option value="{{ $typeOrga->id }}" @selected(old('type_organisation_id')==$typeOrga->id)>{{ $typeOrga->type_organisation_nom }}</option>
                        @endforeach
                    </select>
                    @error('type_organisation_id') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="organisation_telephone">Téléphone</label>
                    <input type="tel" id="organisation_telephone" name="organisation_telephone" value="{{ old('organisation_telephone') }}" maxlength="20" autocomplete="tel">
                    @error('organisation_telephone') <p class="error">{{ $message }}</p> @enderror
                </div>
            </fieldset>

            {{-- 3. Adresse (commune) --}}
            <fieldset>
                <legend>Adresse</legend>
                <div class="row-3">
                    <div class="field">
                        <label for="adresse_numero">N° <span class="optional">(facultatif)</span></label>
                        <input type="number" id="adresse_numero" name="adresse_numero" value="{{ old('adresse_numero') }}" min="0">
                        @error('adresse_numero') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="adresse_rue">Rue <span class="optional">(facultatif)</span></label>
                        <input type="text" id="adresse_rue" name="adresse_rue" value="{{ old('adresse_rue') }}" maxlength="128">
                        @error('adresse_rue') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="field">
                    <label for="adresse_complement">Complément <span class="optional">(facultatif)</span></label>
                    <input type="text" id="adresse_complement" name="adresse_complement" value="{{ old('adresse_complement') }}" maxlength="64">
                </div>
                <div class="row">
                    <div class="field">
                        <label for="adresse_code_postal">Code postal</label>
                        <input type="text" id="adresse_code_postal" name="adresse_code_postal" value="{{ old('adresse_code_postal') }}" maxlength="10" autocomplete="postal-code">
                        @error('adresse_code_postal') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="adresse_ville">Ville</label>
                        <input type="text" id="adresse_ville" name="adresse_ville" value="{{ old('adresse_ville') }}" maxlength="64" autocomplete="address-level2">
                        @error('adresse_ville') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="field">
                    <label for="adresse_pays">Pays</label>
                    <input type="text" id="adresse_pays" name="adresse_pays" value="{{ old('adresse_pays', 'France') }}" maxlength="64" autocomplete="country-name">
                    @error('adresse_pays') <p class="error">{{ $message }}</p> @enderror
                </div>
            </fieldset>

            {{-- 4. Identifiants --}}
            <fieldset>
                <legend>Identifiants</legend>
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email">
                    @error('email') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div class="row">
                    <div class="field">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" name="password" autocomplete="new-password">
                        @error('password') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="password_confirmation">Confirmation</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                    </div>
                </div>
            </fieldset>

            <button type="submit" class="btn btn-block">Créer mon compte</button>
        </form>
    </div>

    <p class="muted">Déjà inscrit ? <a href="{{ route('login') }}">Connecte-toi</a></p>
</main>
@endsection

@push('scripts')
<script>
    // Affiche uniquement les questions qui correspondent au type de compte choisi.
    document.querySelectorAll('input[name="type"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.querySelectorAll('fieldset[data-for]').forEach(function(fs) {
                fs.hidden = fs.dataset.for !== radio.value;
            });
        });
    });
</script>
@endpush