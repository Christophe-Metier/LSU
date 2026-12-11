<?php

namespace App\Support;

/**
 * Questionnaire « Découvrir l'espèce qui vous correspond ».
 *
 * Chaque réponse donne des points à chaque espèce (chien, chat, nac).
 * L'espèce qui totalise le plus de points est proposée.
 * Pour modifier une question, une réponse ou un barème : tout se passe dans questions().
 */
class QuestionnaireEspece
{
    public const ESPECES = ['chien', 'chat', 'nac'];

    /**
     * @return array<string, array{label: string, aide?: string, options: array<string, array{label: string, points: array{chien: int, chat: int, nac: int}}>}>
     */
    public static function questions(): array
    {
        return [
            'logement' => [
                'label' => 'Où vivez-vous ?',
                'options' => [
                    'appartement' => ['label' => 'En appartement, sans extérieur', 'points' => ['chien' => 0, 'chat' => 2, 'nac' => 3]],
                    'balcon' => ['label' => 'En appartement avec balcon ou terrasse', 'points' => ['chien' => 1, 'chat' => 3, 'nac' => 2]],
                    'jardin' => ['label' => 'Dans une maison avec jardin', 'points' => ['chien' => 3, 'chat' => 2, 'nac' => 2]],
                ],
            ],
            'temps' => [
                'label' => 'Combien de temps pouvez-vous lui consacrer chaque jour ?',
                'aide' => 'Promenades, jeux, soins, nettoyage…',
                'options' => [
                    'peu' => ['label' => 'Moins de 30 minutes', 'points' => ['chien' => 0, 'chat' => 2, 'nac' => 2]],
                    'moyen' => ['label' => 'Entre 30 minutes et 1 heure', 'points' => ['chien' => 1, 'chat' => 3, 'nac' => 2]],
                    'beaucoup' => ['label' => 'Plus d\'une heure', 'points' => ['chien' => 3, 'chat' => 2, 'nac' => 1]],
                ],
            ],
            'absence' => [
                'label' => 'Combien d\'heures par jour resterait-il seul ?',
                'options' => [
                    'court' => ['label' => 'Moins de 4 heures', 'points' => ['chien' => 3, 'chat' => 2, 'nac' => 2]],
                    'moyen' => ['label' => 'Entre 4 et 8 heures', 'points' => ['chien' => 1, 'chat' => 3, 'nac' => 2]],
                    'long' => ['label' => 'Plus de 8 heures', 'points' => ['chien' => 0, 'chat' => 2, 'nac' => 2]],
                ],
            ],
            'rythme' => [
                'label' => 'Quel est votre rythme de vie ?',
                'options' => [
                    'sportif' => ['label' => 'Sportif, je bouge beaucoup', 'points' => ['chien' => 3, 'chat' => 0, 'nac' => 0]],
                    'calme' => ['label' => 'Quelques balades tranquilles', 'points' => ['chien' => 2, 'chat' => 2, 'nac' => 1]],
                    'casanier' => ['label' => 'Plutôt casanier', 'points' => ['chien' => 0, 'chat' => 3, 'nac' => 3]],
                ],
            ],
            'budget' => [
                'label' => 'Quel budget mensuel pouvez-vous prévoir ?',
                'aide' => 'Nourriture, litière, vétérinaire, assurance…',
                'options' => [
                    'petit' => ['label' => 'Moins de 30 €', 'points' => ['chien' => 0, 'chat' => 1, 'nac' => 3]],
                    'moyen' => ['label' => 'Entre 30 et 80 €', 'points' => ['chien' => 1, 'chat' => 3, 'nac' => 2]],
                    'grand' => ['label' => 'Plus de 80 €', 'points' => ['chien' => 3, 'chat' => 2, 'nac' => 1]],
                ],
            ],
            'foyer' => [
                'label' => 'Qui vit avec vous ?',
                'options' => [
                    'seul' => ['label' => 'Je vis seul(e)', 'points' => ['chien' => 1, 'chat' => 2, 'nac' => 2]],
                    'adultes' => ['label' => 'Avec d\'autres adultes', 'points' => ['chien' => 2, 'chat' => 2, 'nac' => 2]],
                    'enfants' => ['label' => 'Avec des enfants', 'points' => ['chien' => 3, 'chat' => 2, 'nac' => 1]],
                ],
            ],
            'allergie' => [
                'label' => 'Quelqu\'un est-il allergique aux poils dans votre foyer ?',
                'options' => [
                    'non' => ['label' => 'Non', 'points' => ['chien' => 0, 'chat' => 0, 'nac' => 0]],
                    'oui' => ['label' => 'Oui', 'points' => ['chien' => -1, 'chat' => -3, 'nac' => -1]],
                ],
            ],
            'relation' => [
                'label' => 'Quel type de relation recherchez-vous ?',
                'options' => [
                    'aventure' => ['label' => 'Un compagnon d\'aventures, toujours partant', 'points' => ['chien' => 3, 'chat' => 0, 'nac' => 0]],
                    'independant' => ['label' => 'Un câlin… mais qui sait aussi être indépendant', 'points' => ['chien' => 1, 'chat' => 3, 'nac' => 1]],
                    'douceur' => ['label' => 'Un petit animal à observer et chouchouter', 'points' => ['chien' => 0, 'chat' => 1, 'nac' => 3]],
                ],
            ],
        ];
    }

    /**
     * Présentation de chaque espèce sur la page de résultat.
     *
     * @return array<string, array{nom: string, photo: string, emoji: string, texte: string, conseils: list<string>}>
     */
    public static function especes(): array
    {
        return [
            'chien' => [
                'nom' => 'Un chien',
                'photo' => 'images/chien.png',
                'emoji' => '🐕',
                'texte' => 'Fidèle et plein d\'énergie, le chien a besoin de présence, de sorties quotidiennes et d\'éducation. Il vous le rendra au centuple.',
                'conseils' => [
                    'Prévoyez au moins deux sorties par jour.',
                    'Pensez à l\'éducation dès les premières semaines.',
                    'Renseignez-vous sur la race ou le gabarit adapté à votre logement.',
                ],
            ],
            'chat' => [
                'nom' => 'Un chat',
                'photo' => 'images/chats.png',
                'emoji' => '🐈',
                'texte' => 'Affectueux et indépendant, le chat s\'adapte bien à la vie en appartement et supporte mieux vos absences.',
                'conseils' => [
                    'Prévoyez un arbre à chat et des griffoirs.',
                    'La stérilisation est fortement recommandée.',
                    'Sécurisez fenêtres et balcon.',
                ],
            ],
            'nac' => [
                'nom' => 'Un NAC',
                'photo' => 'images/nac.png',
                'emoji' => '🐇',
                'texte' => 'Lapin, cochon d\'Inde, rat… Les nouveaux animaux de compagnie demandent peu d\'espace mais des soins précis et réguliers.',
                'conseils' => [
                    'Renseignez-vous bien sur les besoins de l\'espèce choisie.',
                    'Beaucoup vivent mieux à deux : pensez à l\'adoption en duo.',
                    'Trouvez un vétérinaire spécialisé NAC près de chez vous.',
                ],
            ],
        ];
    }

    /** Règles de validation : une réponse valide par question. */
    public static function rules(): array
    {
        $rules = [];
        foreach (self::questions() as $cle => $question) {
            $rules[$cle] = ['required', 'in:'.implode(',', array_keys($question['options']))];
        }

        return $rules;
    }

    /**
     * Calcule le résultat à partir des réponses validées.
     *
     * @param  array<string, string>  $reponses
     * @return array<string, int> pourcentage de compatibilité par espèce, du plus haut au plus bas
     */
    public static function resultat(array $reponses): array
    {
        $scores = array_fill_keys(self::ESPECES, 0);
        $max = array_fill_keys(self::ESPECES, 0);

        foreach (self::questions() as $cle => $question) {
            // Question sans réponse (calcul partiel depuis les parcours chien / chat) : ignorée.
            if (! isset($reponses[$cle], $question['options'][$reponses[$cle]])) {
                continue;
            }
            foreach (self::ESPECES as $espece) {
                $max[$espece] += max(array_map(fn ($o) => $o['points'][$espece], $question['options']));
                $scores[$espece] += $question['options'][$reponses[$cle]]['points'][$espece];
            }
        }

        $pourcentages = [];
        foreach (self::ESPECES as $espece) {
            $pourcentages[$espece] = (int) round(max(0, $scores[$espece]) / max(1, $max[$espece]) * 100);
        }

        arsort($pourcentages);

        return $pourcentages;
    }
}
