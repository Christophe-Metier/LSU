<?php

namespace App\Http\Controllers;

use App\Support\ConseilRaces;
use App\Support\Questionnaire;
use App\Support\QuestionnaireEspece;
use App\Support\Sensibilisation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuestionnaireController extends Controller
{
    /** Clé de session où sont gardées les réponses en attendant la création du compte. */
    public const SESSION = 'questionnaire.reponses';

    public function show(): View
    {
        return view('questionnaire.show', self::donneesFormulaire());
    }

    /** Variables attendues par la vue questionnaire._form (aussi utilisées par la landing). */
    public static function donneesFormulaire(): array
    {
        return [
            'premiereQuestion' => Questionnaire::premiereQuestion(),
            'parcours' => Questionnaire::parcours(),
        ];
    }

    /** Envoi du questionnaire. */
    public function resultat(Request $request): View|RedirectResponse
    {
        $reponses = $request->validate(Questionnaire::rules($request->all()), [
            'required' => 'Merci de répondre à cette question.',
            'min' => 'Choisis au moins une réponse.',
            'in' => 'Choisis une des réponses proposées.',
            'array' => 'Choisis une des réponses proposées.',
            'string' => 'Choisis une des réponses proposées.',
            'distinct' => 'Choisis une des réponses proposées.',
        ]);

        // Visiteur non connecté : on garde ses réponses et on lui demande de créer son compte.
        // Après l'inscription (ou la connexion), il est renvoyé vers son résultat.
        if ($request->user() === null) {
            $request->session()->put(self::SESSION, $reponses);
            $request->session()->put('url.intended', route('questionnaire.mon-resultat'));

            if ($request->ajax()) {
                return view('questionnaire._compte_requis');
            }

            return redirect()->route('register')
                ->with('status', 'Plus qu\'une étape : crée ton compte pour découvrir ton résultat.');
        }

        $request->session()->put(self::SESSION, $reponses);

        // Depuis la landing (fetch) : on renvoie seulement le bloc résultat, la page ne change pas.
        if ($request->ajax()) {
            return view('questionnaire._resultat', self::donneesResultat($reponses));
        }

        return view('questionnaire.resultat', self::donneesResultat($reponses));
    }

    /** Résultat du dernier questionnaire rempli (réservé aux utilisateurs connectés). */
    public function monResultat(Request $request): View|RedirectResponse
    {
        $reponses = $request->session()->get(self::SESSION);

        if (! is_array($reponses) || ! isset($reponses[Questionnaire::CHAMP_ESPECE])) {
            return redirect()->route('questionnaire');
        }

        return view('questionnaire.resultat', self::donneesResultat($reponses));
    }

    /** Calcule tout ce qu'affiche la vue résultat à partir des réponses validées. */
    private static function donneesResultat(array $reponses): array
    {
        $choix = $reponses[Questionnaire::CHAMP_ESPECE];
        $especes = QuestionnaireEspece::especes();

        if ($choix === 'sans_preference') {
            // Questionnaire 4 : on calcule l'espèce la plus adaptée.
            $classement = QuestionnaireEspece::resultat($reponses);
            $donnees = [
                'mode' => 'recommandation',
                'classement' => $classement,
                'especes' => $especes,
                'gagnante' => array_key_first($classement),
            ];
        } else {
            // Questionnaires 1 à 3 : l'espèce est choisie, on récapitule les réponses.
            $donnees = [
                'mode' => 'espece',
                'especes' => $especes,
                'gagnante' => $choix,
                'recap' => Questionnaire::recapitulatif($reponses),
                // Correction des questions à bonne réponse (brossage, sorties, repas, budgets…).
                'connaissances' => Questionnaire::connaissances($reponses),
                // Une autre espèce correspondrait-elle mieux ? (null sinon)
                'sensibilisation' => Sensibilisation::pour($choix, $reponses),
            ];
        }

        // Races de la base qui correspondent le plus aux réponses.
        $donnees['racesConseillees'] = ConseilRaces::pour($donnees['gagnante'], $reponses);

        return $donnees;
    }
}
