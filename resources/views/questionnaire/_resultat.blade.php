@include('questionnaire._styles')

@php($espece = $especes[$gagnante])
<div class="quiz-result">
    <div class="result-head">
        <p>Votre résultat</p>
        @if ($mode === 'recommandation')
        <h2>{{ $espece['nom'] }} semble fait pour vous !</h2>
        @else
        <h2>Vous souhaitez adopter {{ \Illuminate\Support\Str::lower($espece['nom']) }}</h2>
        @endif
    </div>

    @if (! empty($sensibilisation))
    @php($autre = $especes[$sensibilisation['espece']])
    <aside class="sensibilisation" role="note">
        <div>
            <h4>Et si {{ \Illuminate\Support\Str::lower($autre['nom']) }} vous correspondait mieux ?</h4>
            <p>
                D'après vos réponses, {{ \Illuminate\Support\Str::lower($autre['nom']) }} serait compatible à
                <strong>{{ $sensibilisation['pourcentage'] }} %</strong> avec votre mode de vie,
                contre <strong>{{ $sensibilisation['pourcentageChoix'] }} %</strong> pour {{ \Illuminate\Support\Str::lower($espece['nom']) }}.
            </p>
            @if ($sensibilisation['raisons'])
            <ul>
                @foreach ($sensibilisation['raisons'] as $raison)
                <li>{{ $raison['question'] }} <strong>{{ $raison['reponse'] }}</strong></li>
                @endforeach
            </ul>
            @endif
            <p class="sensibilisation-note">
                Choisir un animal adapté à son mode de vie, c'est le meilleur moyen d'éviter un abandon.
                Rien ne vous empêche d'adopter {{ \Illuminate\Support\Str::lower($espece['nom']) }} : prenez simplement le temps d'y réfléchir.
            </p>
        </div>
    </aside>
    @endif

    @if (! empty($racesConseillees))
    <section class="ranking">
        <div class="races-head">
            <h4>Les races qui vous correspondent</h4>
            <span class="races-total">{{ count($racesConseillees) }} races classées</span>
        </div>
        <ol class="race-grid">
            @foreach ($racesConseillees as $i => $conseilRace)
            @php($race = $conseilRace['race'])
            <li class="race-card {{ $i < \App\Support\ConseilRaces::NOMBRE ? 'is-top' : '' }}">
                <div class="race-card-head">
                    <span class="race-rang">{{ $i + 1 }}</span>
                    @if ($i < \App\Support\ConseilRaces::NOMBRE)
                    <span class="race-top">Top {{ $i + 1 }}</span>
                    @endif
                    @if ($conseilRace['pourcentage'] !== null)
                    <span class="race-score">{{ $conseilRace['pourcentage'] }} %</span>
                    @endif
                </div>
                <h5>{{ $race->race_nom }}</h5>
                <p class="race-infos">{{ ucfirst($race->race_gabarit) }} · {{ $race->race_type_poil }} · {{ $race->race_origine }}</p>
                @if ($race->race_description)
                <p class="race-desc">{{ $race->race_description }}</p>
                @endif
                @if ($conseilRace['criteres'])
                <ul class="race-criteres">
                    @foreach ($conseilRace['criteres'] as $critere => $ok)
                    <li class="{{ $ok ? 'ok' : 'ko' }}">{{ $ok ? '✓' : '✗' }} {{ $critere }}</li>
                    @endforeach
                </ul>
                @endif
            </li>
            @endforeach
        </ol>
    </section>
    @endif

    @if ($mode === 'recommandation')
    <section class="ranking">
        <h4>Votre compatibilité avec chaque espèce</h4>
        @foreach ($classement as $cle => $pourcentage)
        <div class="rank">
            <strong>{{ ucfirst(\Illuminate\Support\Str::after($especes[$cle]['nom'], ' ')) }}</strong>
            <div class="rank-bar" role="img" aria-label="{{ $pourcentage }} %">
                <div style="width: {{ $pourcentage }}%"></div>
            </div>
            <span class="rank-value">{{ $pourcentage }} %</span>
        </div>
        @endforeach
    </section>
    @elseif (! empty($recap))
    <section class="ranking">
        <h4>Vos réponses</h4>
        <dl class="recap">
            @foreach ($recap as $question => $reponse)
            <dt>{{ $question }}</dt>
            <dd>{{ $reponse }}</dd>
            @endforeach
        </dl>
    </section>
    @endif

    @if (! empty($connaissances['total']))
    @php($taux = $connaissances['score'] / $connaissances['total'])
    <section class="ranking connaissances">
        <h4>Vos connaissances : {{ $connaissances['score'] }} / {{ $connaissances['total'] }}</h4>
        <p class="connaissances-bilan {{ $taux >= 0.8 ? 'ok' : ($taux >= 0.5 ? 'moyen' : 'ko') }}">
            @if ($taux >= 0.8)
            Bravo, vous connaissez bien les besoins de votre futur compagnon !
            @elseif ($taux >= 0.5)
            Pas mal, mais certains points méritent d'être approfondis avant l'adoption.
            @else
            Prenez le temps de bien vous renseigner sur ses besoins avant d'adopter.
            @endif
        </p>
        <ol class="correction">
            @foreach ($connaissances['details'] as $d)
            <li class="{{ $d['juste'] ? 'juste' : 'faux' }}">
                <p class="correction-question">{{ $d['juste'] ? '✓' : '✗' }} {{ $d['question'] }}</p>
                @if ($d['juste'])
                <p>{{ $d['reponse'] }}</p>
                @else
                <p>Votre réponse : <s>{{ $d['reponse'] }}</s><br>Bonne réponse : <strong>{{ $d['bonneReponse'] }}</strong></p>
                @endif
                <p class="correction-explication">{{ $d['explication'] }}</p>
            </li>
            @endforeach
        </ol>
    </section>
    @endif

    <div class="result-actions">
        <a href="{{ route('questionnaire') }}" class="btn btn-outline" data-restart>Refaire le questionnaire</a>
        @guest
        <a href="{{ route('register') }}" class="btn">Trouver mon match</a>
        @else
        <a href="{{ route('landing') }}#especes" class="btn" data-close>Voir les espèces</a>
        @endguest
    </div>

    <p class="result-note">Ce résultat est indicatif : un refuge ou une association saura vous conseiller au cas par cas.</p>
</div>