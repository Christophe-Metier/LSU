<?php

namespace App\Support;

/**
 * Sensibilisation : prévient l'utilisateur quand, d'après ses réponses,
 * une autre espèce que celle qu'il a choisie correspondrait mieux à son mode de vie.
 *
 * Les réponses du parcours (chien ou chat) sont traduites dans les questions du
 * questionnaire 4 (logement, absence, foyer, budget) pour réutiliser son barème.
 */
class Sensibilisation
{
    /** Écart minimal (en points de %) pour afficher le message. */
    public const ECART = 15;

    /** Traduction : question du parcours => [question du questionnaire 4, [réponse parcours => réponse questionnaire 4]]. */
    private const CORRESPONDANCES = [
        'chien' => [
            'chien_logement' => ['logement', ['appartement' => 'appartement', 'maison_sans_jardin' => 'balcon', 'maison_avec_jardin' => 'jardin']],
            'chien_absence' => ['absence', ['moins_4h' => 'court', '4_8h' => 'moyen', 'plus_8h' => 'long', 'jours' => 'long']],
            'chien_budget' => ['budget', ['moins_50' => 'petit', '50_100' => 'moyen', '100_150' => 'grand', 'plus_150' => 'grand']],
            'chien_foyer' => ['foyer', null],
        ],
        'chat' => [
            'chat_logement' => ['logement', ['appartement' => 'appartement', 'maison_sans_jardin' => 'balcon', 'maison_avec_jardin' => 'jardin']],
            'chat_absence' => ['absence', ['moins_4h' => 'court', '4_8h' => 'moyen', 'plus_8h' => 'long', 'jours' => 'long']],
            'chat_budget' => ['budget', ['moins_20' => 'petit', '20_50' => 'moyen', '50_100' => 'moyen', 'plus_100' => 'grand']],
            'chat_foyer' => ['foyer', null],
        ],
        'nac' => [
            'nac_logement' => ['logement', ['appartement' => 'appartement', 'maison_sans_jardin' => 'balcon', 'maison_avec_jardin' => 'jardin']],
            'nac_absence' => ['absence', ['moins_4h' => 'court', '4_8h' => 'moyen', 'plus_8h' => 'long', 'jours' => 'long']],
            'nac_budget' => ['budget', ['moins_20' => 'petit', '20_50' => 'moyen', '50_100' => 'moyen', 'plus_100' => 'grand']],
            'nac_foyer' => ['foyer', null],
        ],
    ];

    /**
     * @return array{espece: string, pourcentage: int, pourcentageChoix: int, raisons: list<array{question: string, reponse: string}>}|null
     */
    public static function pour(string $choix, array $reponses): ?array
    {
        if (! isset(self::CORRESPONDANCES[$choix])) {
            return null;
        }

        // Réponses traduites dans le questionnaire 4, et libellé lisible de chacune.
        $traduites = [];
        $libelles = [];
        $questionsParcours = Questionnaire::parcours()[$choix]['questions'];

        foreach (self::CORRESPONDANCES[$choix] as $cle => [$cleQ4, $table]) {
            if (! isset($reponses[$cle])) {
                continue;
            }
            $valeur = $table === null ? self::foyer((array) $reponses[$cle]) : ($table[$reponses[$cle]] ?? null);
            if ($valeur === null) {
                continue;
            }
            $traduites[$cleQ4] = $valeur;

            $choisies = array_map(fn ($v) => $questionsParcours[$cle]['options'][$v]['label'], (array) $reponses[$cle]);
            $libelles[$cleQ4] = ['question' => $questionsParcours[$cle]['label'], 'reponse' => implode(', ', $choisies)];
        }

        if (! $traduites) {
            return null;
        }

        $pourcentages = QuestionnaireEspece::resultat($traduites);
        $meilleure = array_key_first($pourcentages);

        if ($meilleure === $choix || $pourcentages[$meilleure] - $pourcentages[$choix] < self::ECART) {
            return null;
        }

        // Raisons : les réponses qui donnent plus de points à l'autre espèce qu'à celle choisie.
        $raisons = [];
        foreach ($traduites as $cleQ4 => $valeur) {
            $points = QuestionnaireEspece::questions()[$cleQ4]['options'][$valeur]['points'];
            if ($points[$meilleure] > $points[$choix]) {
                $raisons[] = $libelles[$cleQ4];
            }
        }

        return [
            'espece' => $meilleure,
            'pourcentage' => $pourcentages[$meilleure],
            'pourcentageChoix' => $pourcentages[$choix],
            'raisons' => $raisons,
        ];
    }

    /** « Avec qui vivra-t-il ? » (plusieurs réponses) => réponse unique du questionnaire 4. */
    private static function foyer(array $choix): string
    {
        return match (true) {
            in_array('enfants', $choix, true) => 'enfants',
            in_array('adultes', $choix, true) => 'adultes',
            default => 'seul',
        };
    }
}
