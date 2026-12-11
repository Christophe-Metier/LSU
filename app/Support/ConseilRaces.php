<?php

namespace App\Support;

use App\Models\Race;

/**
 * Classe toutes les races de l'espèce retenue selon les réponses du questionnaire.
 *
 * On garde les races de l'espèce retenue, puis on compte les critères respectés :
 * le gabarit (question « taille » du chien) et le type de poil (chien et chat).
 * Une réponse « Sans préférence » n'est pas un critère.
 */
class ConseilRaces
{
    /** Nombre de races mises en avant (« Top ») en tête de liste ; toutes les races sont classées. */
    public const NOMBRE = 3;

    /**
     * @return list<array{race: Race, criteres: array<string, bool>, score: int, pourcentage: int|null}>
     */
    public static function pour(string $espece, array $reponses): array
    {
        $criteres = self::criteres($reponses);

        return Race::where('race_espece', $espece)
            ->orderBy('race_nom')
            ->get()
            ->map(function (Race $race) use ($criteres) {
                $resultat = [];
                foreach ($criteres as $colonne => [$libelle, $valeur]) {
                    $resultat[$libelle.' '.$valeur] = $race->{$colonne} === $valeur;
                }

                $score = count(array_filter($resultat));

                return [
                    'race' => $race,
                    'criteres' => $resultat,
                    'score' => $score,
                    // Pourcentage de critères respectés (null quand aucune préférence n'a été donnée).
                    'pourcentage' => $resultat ? (int) round($score / count($resultat) * 100) : null,
                ];
            })
            ->sortByDesc('score')
            ->values()
            ->all();
    }

    /** Colonne de RACE => [libellé, valeur souhaitée], d'après les réponses. */
    private static function criteres(array $r): array
    {
        $souhaits = [
            'race_gabarit' => ['Gabarit', $r['chien_taille'] ?? null],
            'race_type_poil' => ['Poil', $r['chien_poil'] ?? $r['chat_pelage'] ?? null],
        ];

        return array_filter($souhaits, fn ($s) => $s[1] !== null && $s[1] !== 'sans_preference');
    }
}
