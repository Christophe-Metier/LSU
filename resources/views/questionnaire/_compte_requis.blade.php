@include('questionnaire._styles')

{{-- Affiché à la place du résultat quand le visiteur n'est pas connecté. Ses réponses sont gardées en session. --}}
<div class="quiz-result compte-requis">
    <div class="result-head">
        <p>Votre résultat est prêt</p>
        <h2>Plus qu'une étape !</h2>
    </div>

    <p class="compte-requis-texte">
        Créez votre compte pour découvrir l'espèce et les races qui vous correspondent.
        Vos réponses sont gardées : vous verrez votre résultat juste après.
    </p>

    <div class="result-actions">
        <a href="{{ route('register') }}" class="btn">Créer mon compte</a>
        <a href="{{ route('login') }}" class="btn btn-outline">J'ai déjà un compte</a>
    </div>
</div>
