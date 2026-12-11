@include('questionnaire._styles')

@php($choixActuel = old(\App\Support\Questionnaire::CHAMP_ESPECE))

<div class="quiz-head">
    <h2>Découvrez l'espèce qui vous correspond</h2>
    <p>Quelques questions rapides pour trouver le compagnon adapté à votre mode de vie.</p>
</div>

@if ($errors->any())
    <div class="alert alert-error">Il manque des réponses : complète les questions signalées.</div>
@endif

<form method="POST" action="{{ route('questionnaire.resultat') }}" class="quiz-form" novalidate>
    @csrf

    <div class="progress" aria-hidden="true"><div class="progress-bar"></div></div>
    <p class="progress-label" aria-live="polite"></p>

    {{-- Première question : elle décide du questionnaire qui suit --}}
    <fieldset class="question question-root" data-root @error('espece') data-error @enderror>
        <legend class="root-title">{{ $premiereQuestion['label'] }}</legend>
        <div class="root-options">
            @foreach ($premiereQuestion['options'] as $valeur => $option)
                <label class="root-option">
                    <input type="radio" name="{{ \App\Support\Questionnaire::CHAMP_ESPECE }}" value="{{ $valeur }}" @checked($choixActuel === $valeur)>
                    <span>{{ $option['label'] }}</span>
                </label>
            @endforeach
        </div>
        @error('espece') <p class="error">{{ $message }}</p> @enderror
    </fieldset>

    {{-- Questionnaires 1 à 4 : seul celui du parcours choisi est affiché et envoyé --}}
    @foreach ($parcours as $cleParcours => $unParcours)
        @foreach ($unParcours['questions'] as $cle => $question)
            @php($multiple = ! empty($question['multiple']))
            <fieldset class="question" data-parcours="{{ $cleParcours }}"
                @if ($multiple) data-multiple @endif
                @isset($question['si']) data-si='@json($question['si'])' @endisset
                @if ($errors->has($cle) || $errors->has($cle.'.*')) data-error @endif>
                <legend>{{ $question['label'] }}</legend>
                @isset($question['aide'])
                    <p class="aide">{{ $question['aide'] }}</p>
                @endisset

                <div class="options">
                    @foreach ($question['options'] as $valeur => $option)
                        <label class="option">
                            @if ($multiple)
                                <input type="checkbox" name="{{ $cle }}[]" value="{{ $valeur }}" @checked($choixActuel === $cleParcours && in_array($valeur, (array) old($cle, []), true))>
                            @else
                                <input type="radio" name="{{ $cle }}" value="{{ $valeur }}" @checked($choixActuel === $cleParcours && old($cle) === $valeur)>
                            @endif
                            <span>{{ $option['label'] }}</span>
                        </label>
                    @endforeach
                </div>
                @if ($errors->has($cle) || $errors->has($cle.'.*'))
                    <p class="error">{{ $errors->first($cle) ?: $errors->first($cle.'.*') }}</p>
                @endif
            </fieldset>
        @endforeach
    @endforeach

    <div class="quiz-nav">
        <button type="button" class="btn btn-outline" data-prev>Précédent</button>
        <button type="button" class="btn" data-next>Suivant</button>
        <button type="submit" class="btn" data-submit hidden>Voir mon résultat</button>
    </div>

    <button type="submit" class="btn btn-block submit-all">Voir mon résultat</button>
</form>

@once
@push('scripts')
<script>
/**
 * Questionnaire pas à pas.
 * - La première question (data-root) choisit le parcours : chien, chat, nac ou sans_preference.
 * - Ensuite, seules les questions de ce parcours (data-parcours="...") sont affichées et envoyées.
 * window.LsuQuiz.init(form) renvoie { reset, missing, show }.
 */
window.LsuQuiz = {
    init: function (form) {
        var root = form.querySelector('[data-root]');
        var all = Array.prototype.slice.call(form.querySelectorAll('[data-parcours]'));
        var bar = form.querySelector('.progress-bar');
        var label = form.querySelector('.progress-label');
        var prev = form.querySelector('[data-prev]');
        var next = form.querySelector('[data-next]');
        var submit = form.querySelector('[data-submit]');
        var steps = [root];
        var current = 0;

        form.classList.add('is-stepper');

        function answered(step) { return !!step.querySelector('input:checked'); }
        function chosen() { var c = root.querySelector('input:checked'); return c ? c.value : null; }
        // Valeurs cochées d'une question (bouton radio ou cases à cocher « nom[] »).
        function valuesOf(name) {
            return Array.prototype.map.call(form.querySelectorAll('input[name="' + name + '"]:checked, input[name="' + name + '[]"]:checked'), function (c) { return c.value; });
        }

        // Question conditionnelle (data-si) : posée seulement si la réponse attendue a été donnée.
        function conditionOk(fs) {
            if (!fs.dataset.si) return true;
            var si = JSON.parse(fs.dataset.si);
            return Object.keys(si).every(function (cle) {
                return valuesOf(cle).some(function (v) { return si[cle].indexOf(v) > -1; });
            });
        }

        // Active uniquement les questions posées (parcours choisi + conditions) : les autres ne sont ni affichées ni envoyées.
        function applyParcours() {
            var p = chosen();
            steps = [root];
            all.forEach(function (fs) {
                var on = fs.dataset.parcours === p && conditionOk(fs);
                fs.disabled = !on;
                fs.classList.toggle('is-out', !on);
                if (on) steps.push(fs);
            });
        }

        function show(i) {
            current = Math.max(0, Math.min(steps.length - 1, i));
            [root].concat(all).forEach(function (s) { s.classList.toggle('is-active', s === steps[current]); });
            var last = current === steps.length - 1 && chosen() !== null;
            prev.style.visibility = current === 0 ? 'hidden' : 'visible';
            next.hidden = last;
            submit.hidden = !last;
            next.disabled = submit.disabled = !answered(steps[current]);
            var total = chosen() ? steps.length : null;
            bar.style.width = total ? ((current + 1) / total * 100) + '%' : '8%';
            label.textContent = total ? 'Question ' + (current + 1) + ' sur ' + total : 'Question 1';
        }

        root.addEventListener('change', function () {
            applyParcours();
            show(0);
            // Passe à la première question du parcours (s'il en a).
            if (steps.length > 1) setTimeout(function () { if (current === 0) show(1); }, 250);
        });

        all.forEach(function (step) {
            step.addEventListener('change', function () {
                applyParcours(); // une réponse peut faire apparaître ou disparaître une question conditionnelle
                var idx = steps.indexOf(step);
                show(idx);
                // Passage automatique à la suivante, sauf pour les questions à choix multiples.
                if (!step.hasAttribute('data-multiple') && idx > -1 && idx < steps.length - 1) {
                    setTimeout(function () { if (current === idx) show(idx + 1); }, 250);
                }
            });
        });

        prev.addEventListener('click', function () { show(current - 1); });
        next.addEventListener('click', function () { show(current + 1); });

        function missing() { return steps.findIndex(function (s) { return !answered(s); }); }

        form.addEventListener('submit', function (e) {
            var m = missing();
            if (m >= 0) { e.preventDefault(); e.stopImmediatePropagation(); show(m); }
        });

        // Départ : question en erreur, sinon première sans réponse.
        applyParcours();
        var start = steps.findIndex(function (s) { return s.hasAttribute('data-error'); });
        if (start < 0) start = missing();
        show(start < 0 ? steps.length - 1 : start);

        return {
            reset: function () { form.reset(); applyParcours(); show(0); },
            missing: missing,
            show: show,
        };
    }
};
</script>
@endpush
@endonce
