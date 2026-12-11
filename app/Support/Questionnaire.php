<?php

namespace App\Support;

/**
 * Parcours du questionnaire « Découvrir l'espèce qui vous correspond ».
 *
 * 1. Première question : « Quelle espèce souhaitez-vous adopter ? »
 * 2. Selon la réponse, un des 4 questionnaires suit :
 *    - chien           → Questionnaire 1
 *    - chat            → Questionnaire 2
 *    - nac             → Questionnaire 3
 *    - sans_preference → Questionnaire 4 (recommande une espèce, voir QuestionnaireEspece)
 *
 * Format d'une question :
 *   'cle_unique' => [
 *       'label' => 'Texte de la question ?',
 *       'aide' => 'Texte d\'aide facultatif',
 *       'multiple' => true,                       // facultatif : plusieurs réponses possibles (cases à cocher)
 *       'si' => ['autre_cle' => ['valeur']],      // facultatif : affichée seulement si autre_cle a l'une de ces valeurs
 *       'bonne' => 'valeur',                      // facultatif : question de connaissances, corrigée dans le résultat
 *       'explication' => 'Pourquoi c\'est la bonne réponse',
 *       'options' => self::options(['valeur' => 'Texte de la réponse', ...]),
 *   ],
 * Les clés de question doivent être uniques dans tout le fichier (préfixes : chien_, chat_, nac_).
 */
class Questionnaire
{
    public const CHAMP_ESPECE = 'espece';

    public static function premiereQuestion(): array
    {
        return [
            'label' => 'Quelle espèce souhaitez-vous adopter ?',
            'options' => self::options([
                'chien' => 'Chien',
                'chat' => 'Chat',
                'nac' => 'NAC',
                'sans_preference' => 'Sans préférence',
            ]),
        ];
    }

    /**
     * @return array<string, array{titre: string, questions: array}>
     */
    public static function parcours(): array
    {
        return [
            'chien' => [
                'titre' => 'Questionnaire 1 : Chien',
                'questions' => self::questionsChien(),
            ],
            'chat' => [
                'titre' => 'Questionnaire 2 : Chat',
                'questions' => self::questionsChat(),
            ],
            // Questionnaire 3 : NAC
            'nac' => [
                'titre' => 'Questionnaire 3 : NAC',
                'questions' => self::questionsNac(),
            ],
            'sans_preference' => [
                'titre' => 'Questionnaire 4 : Sans préférence',
                'questions' => QuestionnaireEspece::questions(),
            ],
        ];
    }

    /** Questionnaire 1 : Chien (ordre et embranchements du schéma « version simplifiée ») */
    private static function questionsChien(): array
    {
        return [
            'chien_age' => [
                'label' => 'Quel âge de chien recherchez-vous ?',
                'options' => self::options(['chiot' => 'Chiot', 'jeune_adulte' => 'Jeune / Adulte', 'senior' => 'Sénior', 'sans_preference' => 'Sans préférence']),
            ],
            'chien_sexe' => [
                'label' => 'Avez-vous une préférence concernant le sexe ?',
                'options' => self::options(['femelle' => 'Femelle', 'male' => 'Mâle', 'sans_preference' => 'Sans préférence']),
            ],
            'chien_taille' => [
                'label' => 'Quelle taille de chien préférez-vous ?',
                'options' => self::options([
                    'petit' => 'Petit (moins de 10 kg)',
                    'moyen' => 'Moyen (entre 10 et 25 kg)',
                    'grand' => 'Grand (plus de 25 kg)',
                    'sans_preference' => 'Sans préférence',
                ]),
            ],
            'chien_poil' => [
                'label' => 'Quelle longueur de poil préférez-vous ?',
                'options' => self::options(['court' => 'Court', 'long' => 'Long', 'sans_preference' => 'Sans préférence']),
            ],
            // « Long » → question sur le brossage
            'chien_entretien' => [
                'label' => 'À quelle fréquence faut-il brosser un chien à poils longs pour entretenir correctement son pelage ?',
                'si' => ['chien_poil' => ['long']],
                'bonne' => 'quotidien',
                'explication' => 'Un chien à poils longs doit généralement être brossé tous les jours afin d\'éviter la formation de nœuds, de retirer les poils morts et de préserver la santé de sa peau. La fréquence peut varier selon la race et la nature du pelage.',
                'options' => self::options(['hebdomadaire' => 'Une fois / semaine', 'deux_jours' => 'Tous les deux jours', 'quotidien' => 'Quotidiennement', 'mensuel' => 'Une fois / mois']),
            ],
            'chien_temperament' => [
                'label' => 'Quel tempérament recherchez-vous ?',
                'aide' => 'Sélection multiple',
                'multiple' => true,
                'options' => self::options(['calme' => 'Calme', 'joueur' => 'Joueur', 'affectueux' => 'Affectueux', 'independant' => 'Indépendant']),
            ],
            // « Joueur » coché → question sur les sorties
            'chien_sorties' => [
                'label' => 'Combien de fois par jour faut-il sortir un chien ?',
                'si' => ['chien_temperament' => ['joueur']],
                'bonne' => 'trois_quatre',
                'explication' => 'Un chien doit pouvoir faire ses besoins régulièrement. Plusieurs sorties quotidiennes sont nécessaires, dont de vraies promenades pour se dépenser et découvrir son environnement.',
                'options' => self::options(['une' => 'Une fois / jour', 'deux' => 'Deux fois / jour', 'trois_quatre' => 'Trois à quatre / jour', 'reclame' => 'Uniquement lorsqu\'il réclame']),
            ],
            'chien_foyer' => [
                'label' => 'Avec qui le chien vivra-t-il ?',
                'aide' => 'Plusieurs réponses possibles',
                'multiple' => true,
                'options' => self::options(['adultes' => 'Adulte(s)', 'enfants' => 'Enfant(s)', 'chats' => 'Chat(s)', 'chiens' => 'Chien(s)']),
            ],
            'chien_logement' => [
                'label' => 'Dans quel type de logement vivez-vous ?',
                'options' => self::options(['appartement' => 'Appartement', 'maison_sans_jardin' => 'Maison sans jardin', 'maison_avec_jardin' => 'Maison avec jardin']),
            ],
            'chien_absence' => [
                'label' => 'Combien de temps êtes-vous absent(e) de votre domicile chaque jour ?',
                'options' => self::options(['moins_4h' => 'Moins de 4 heures', '4_8h' => 'Entre 4 et 8 heures', 'plus_8h' => 'Plus de 8 heures', 'jours' => 'Des jours']),
            ],
            'chien_repas' => [
                'label' => 'Combien de fois par jour faut-il nourrir un chien adulte ?',
                'bonne' => 'deux',
                'explication' => 'Deux repas par jour sont généralement recommandés pour un chien adulte, avec une ration adaptée à son poids, son âge et son activité.',
                'options' => self::options(['une' => 'Une fois / jour', 'deux' => 'Deux fois / jour', 'trois_quatre' => 'Trois à quatre / jour', 'reclame' => 'Uniquement lorsqu\'il réclame']),
            ],
            'chien_budget_nourriture' => [
                'label' => 'Quel budget mensuel prévoir pour la nourriture d\'un grand chien ?',
                'bonne' => '50_100',
                'explication' => 'Petit chien : 15 à 30 €/mois. Chien moyen : 30 à 60 €/mois. Grand chien : 50 à 100 €/mois, voire davantage.',
                'options' => self::options(['moins_20' => 'Moins de 20 €', '20_50' => 'Entre 20 et 50 €', '50_100' => 'Entre 50 et 100 €', 'plus_100' => 'Plus de 100 €']),
            ],
            'chien_experience' => [
                'label' => 'Avez-vous déjà eu un chien ?',
                'options' => self::options(['oui' => 'Oui', 'non' => 'Non']),
            ],
            'chien_education' => [
                'label' => 'Qui va éduquer votre chien ?',
                'options' => self::options(['moi_meme' => 'Moi-même', 'entourage' => 'Membre de mon entourage', 'educateur' => 'Éducateur']),
            ],
            // « Éducateur » → question sur le budget de l'éducateur
            'chien_budget_educateur' => [
                'label' => 'Quel budget faut-il prévoir en moyenne pour faire appel à un éducateur canin ?',
                'si' => ['chien_education' => ['educateur']],
                'bonne' => '30_60',
                'explication' => 'Une séance individuelle avec un éducateur canin coûte généralement entre 30 et 60 €, selon le professionnel, la région et le type d\'accompagnement. Les forfaits d\'éducation ou les cours collectifs peuvent avoir des tarifs différents.',
                'options' => self::options(['10_20' => '10 à 20 € / séance', '30_60' => '30 à 60 € / séance', '100_150' => '100 à 150 € / séance', 'gratuit' => 'Gratuit']),
            ],
            'chien_engagement' => [
                'label' => 'Êtes-vous prêt(e) à accueillir un chien et à vous engager auprès de lui pour toute sa vie ?',
                'options' => self::options([
                    'pret' => 'Oui, je suis prêt(e) et j\'ai conscience des responsabilités.',
                    'questions' => 'Oui, mais j\'ai encore quelques questions.',
                    'renseigner' => 'Pas totalement, j\'ai encore besoin de me renseigner.',
                    'pas_conscience' => 'Je n\'avais pas conscience de toutes les responsabilités avant ce questionnaire.',
                ]),
            ],
        ];
    }

    /** Questionnaire 2 : Chat */
    private static function questionsChat(): array
    {
        return [
            'chat_age' => [
                'label' => 'Quel âge de chat recherchez-vous ?',
                'options' => self::options(['chaton' => 'Chaton', 'jeune_adulte' => 'Jeune / Adulte', 'senior' => 'Sénior', 'sans_preference' => 'Sans préférence']),
            ],
            'chat_sexe' => [
                'label' => 'Avez-vous une préférence concernant le sexe ?',
                'options' => self::options(['femelle' => 'Femelle', 'male' => 'Mâle', 'sans_preference' => 'Sans préférence']),
            ],
            'chat_pelage' => [
                'label' => 'Quel pelage préférez-vous ?',
                'options' => self::options(['court' => 'Poil court', 'long' => 'Poil long', 'sans_preference' => 'Sans préférence']),
            ],
            'chat_entretien' => [
                'label' => 'Quel entretien du pelage êtes-vous prêt(e) à assurer ?',
                'si' => ['chat_pelage' => ['long']],
                'options' => self::options(['quotidien' => 'Quotidien', 'hebdomadaire' => 'Hebdomadaire', 'occasionnel' => 'Occasionnel']),
            ],
            'chat_temperament' => [
                'label' => 'Quel tempérament recherchez-vous ?',
                'aide' => 'Plusieurs réponses possibles',
                'multiple' => true,
                'options' => self::options(['calme' => 'Calme', 'joueur' => 'Joueur', 'affectueux' => 'Affectueux', 'independant' => 'Indépendant']),
            ],
            'chat_logement' => [
                'label' => 'Dans quel type de logement vivez-vous ?',
                'options' => self::options(['appartement' => 'Appartement', 'maison_sans_jardin' => 'Maison sans jardin', 'maison_avec_jardin' => 'Maison avec jardin']),
            ],
            'chat_sortie' => [
                'label' => 'Voulez-vous laisser sortir votre chat ?',
                'options' => self::options(['oui' => 'Oui', 'non' => 'Non']),
            ],
            'chat_absence' => [
                'label' => 'Combien de temps êtes-vous absent(e) de votre domicile chaque jour ?',
                'options' => self::options(['moins_4h' => 'Moins de 4 heures', '4_8h' => 'Entre 4 et 8 heures', 'plus_8h' => 'Plus de 8 heures', 'jours' => 'Des jours']),
            ],
            'chat_foyer' => [
                'label' => 'Avec qui le chat vivra-t-il ?',
                'aide' => 'Plusieurs réponses possibles',
                'multiple' => true,
                'options' => self::options(['seul' => 'Seul(e)', 'adultes' => 'Adulte(s)', 'enfants' => 'Enfant(s)', 'chats' => 'Chat(s)', 'chiens' => 'Chien(s)']),
            ],
            'chat_budget' => [
                'label' => 'Quel budget mensuel prévoyez-vous pour votre chat ?',
                'options' => self::options(['moins_20' => 'Moins de 20 €', '20_50' => 'Entre 20 et 50 €', '50_100' => 'Entre 50 et 100 €', 'plus_100' => 'Plus de 100 €']),
            ],
            'chat_experience' => [
                'label' => 'Avez-vous déjà eu un chat ?',
                'options' => self::options(['oui' => 'Oui', 'non' => 'Non']),
            ],
        ];
    }

    /**
     * Questionnaire 3 : NAC
     * Mêmes thèmes que le chien, avec quelques questions un peu plus exigeantes
     * (espace, vie en groupe, vétérinaire spécialisé, vacances).
     */
    private static function questionsNac(): array
    {
        return [
            'nac_type' => [
                'label' => 'Quel NAC envisagez-vous d\'adopter ?',
                'options' => self::options([
                    'lapin' => 'Lapin', 'cochon_inde' => 'Cochon d\'Inde', 'rat' => 'Rat ou souris',
                    'furet' => 'Furet', 'oiseau' => 'Oiseau', 'reptile' => 'Reptile', 'sans_preference' => 'Sans préférence',
                ]),
            ],
            'nac_age' => [
                'label' => 'Quel âge de NAC recherchez-vous ?',
                'options' => self::options(['jeune' => 'Jeune', 'adulte' => 'Adulte', 'senior' => 'Senior', 'sans_preference' => 'Sans préférence']),
            ],
            'nac_sexe' => [
                'label' => 'Avez-vous une préférence concernant le sexe ?',
                'options' => self::options(['femelle' => 'Femelle', 'male' => 'Mâle', 'sans_preference' => 'Sans préférence']),
            ],
            'nac_groupe' => [
                'label' => 'Êtes-vous prêt(e) à adopter au moins deux animaux ?',
                'aide' => 'Lapins, cochons d\'Inde et rats sont des animaux sociaux qui vivent mal seuls.',
                'si' => ['nac_type' => ['lapin', 'cochon_inde', 'rat', 'sans_preference']],
                'options' => self::options(['oui' => 'Oui', 'non' => 'Non, un seul', 'reflechir' => 'Je dois y réfléchir']),
            ],
            'nac_espace' => [
                'label' => 'Quel espace pouvez-vous lui consacrer ?',
                'options' => self::options([
                    'cage' => 'Une cage ou un terrarium',
                    'enclos' => 'Un grand enclos ou une pièce dédiée',
                    'liberte' => 'Il vivra en liberté dans la maison',
                ]),
            ],
            'nac_entretien' => [
                'label' => 'À quelle fréquence pouvez-vous nettoyer son espace de vie ?',
                'options' => self::options(['quotidien' => 'Tous les jours', 'plusieurs' => 'Plusieurs fois par semaine', 'hebdomadaire' => 'Une fois par semaine']),
            ],
            'nac_temperament' => [
                'label' => 'Quel tempérament recherchez-vous ?',
                'aide' => 'Plusieurs réponses possibles',
                'multiple' => true,
                'options' => self::options([
                    'calme' => 'Calme', 'joueur' => 'Joueur', 'affectueux' => 'Affectueux',
                    'independant' => 'Indépendant', 'observer' => 'Plutôt à observer qu\'à manipuler',
                ]),
            ],
            'nac_logement' => [
                'label' => 'Dans quel type de logement vivez-vous ?',
                'options' => self::options(['appartement' => 'Appartement', 'maison_sans_jardin' => 'Maison sans jardin', 'maison_avec_jardin' => 'Maison avec jardin']),
            ],
            'nac_absence' => [
                'label' => 'Combien de temps êtes-vous absent(e) de votre domicile chaque jour ?',
                'options' => self::options(['moins_4h' => 'Moins de 4 heures', '4_8h' => 'Entre 4 et 8 heures', 'plus_8h' => 'Plus de 8 heures', 'jours' => 'Des jours']),
            ],
            'nac_foyer' => [
                'label' => 'Avec qui le NAC vivra-t-il ?',
                'aide' => 'Plusieurs réponses possibles',
                'multiple' => true,
                'options' => self::options(['seul' => 'Seul(e)', 'adultes' => 'Adulte(s)', 'enfants' => 'Enfant(s)', 'chats' => 'Chat(s)', 'chiens' => 'Chien(s)']),
            ],
            'nac_budget' => [
                'label' => 'Quel budget mensuel prévoyez-vous pour votre NAC ?',
                'aide' => 'Nourriture, litière, matériel, vétérinaire…',
                'options' => self::options(['moins_20' => 'Moins de 20 €', '20_50' => 'Entre 20 et 50 €', '50_100' => 'Entre 50 et 100 €', 'plus_100' => 'Plus de 100 €']),
            ],
            'nac_experience' => [
                'label' => 'Avez-vous déjà eu un NAC ?',
                'options' => self::options(['meme' => 'Oui, de la même espèce', 'autre' => 'Oui, d\'une autre espèce', 'non' => 'Non']),
            ],
            'nac_veterinaire' => [
                'label' => 'Avez-vous un vétérinaire spécialisé NAC près de chez vous ?',
                'options' => self::options(['oui' => 'Oui', 'chercher' => 'Non, mais je vais en chercher un', 'savais_pas' => 'Je ne savais pas que c\'était utile']),
            ],
            'nac_vacances' => [
                'label' => 'Qui s\'occupera de lui pendant vos vacances ?',
                'options' => self::options([
                    'entourage' => 'Un membre de mon entourage',
                    'pension' => 'Une pension ou un pet-sitter NAC',
                    'emmene' => 'Je l\'emmène avec moi',
                    'pas_pense' => 'Je n\'y ai pas encore pensé',
                ]),
            ],
        ];
    }

    /** Transforme ['valeur' => 'Texte'] en options au format attendu. */
    private static function options(array $libelles): array
    {
        return array_map(fn (string $label) => ['label' => $label], $libelles);
    }

    /** La question doit-elle être posée, vu les réponses déjà données ? */
    public static function estPosee(array $question, array $reponses): bool
    {
        foreach ($question['si'] ?? [] as $cle => $valeurs) {
            // Réponse unique ou choix multiple : il suffit qu'une des réponses attendues soit donnée.
            $donnees = array_map('strval', array_filter((array) ($reponses[$cle] ?? []), 'is_scalar'));
            if (! array_intersect($donnees, $valeurs)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Questions réellement posées pour ces réponses (parcours choisi + conditions remplies).
     *
     * @return array<string, array>
     */
    public static function questionsPosees(array $reponses): array
    {
        $questions = self::parcours()[$reponses[self::CHAMP_ESPECE] ?? null]['questions'] ?? [];

        return array_filter($questions, fn ($q) => self::estPosee($q, $reponses));
    }

    /** Règles de validation : la première question, puis uniquement les questions posées. */
    public static function rules(array $reponses): array
    {
        $rules = [
            self::CHAMP_ESPECE => ['required', 'in:'.implode(',', array_keys(self::premiereQuestion()['options']))],
        ];

        foreach (self::questionsPosees($reponses) as $cle => $question) {
            $valeurs = 'in:'.implode(',', array_keys($question['options']));

            if (! empty($question['multiple'])) {
                $rules[$cle] = ['required', 'array', 'min:1'];
                $rules[$cle.'.*'] = ['distinct', $valeurs];
            } else {
                $rules[$cle] = ['required', 'string', $valeurs];
            }
        }

        return $rules;
    }

    /**
     * Récapitulatif lisible : texte de la question => texte de la (des) réponse(s).
     *
     * @return array<string, string>
     */
    public static function recapitulatif(array $reponses): array
    {
        $recap = [];
        foreach (self::questionsPosees($reponses) as $cle => $question) {
            if (isset($question['bonne'])) {
                continue; // questions de connaissances : corrigées à part (voir connaissances())
            }
            $choix = (array) $reponses[$cle];
            $recap[$question['label']] = implode(', ', array_map(fn ($v) => $question['options'][$v]['label'], $choix));
        }

        return $recap;
    }

    /**
     * Correction des questions de connaissances (celles qui ont une 'bonne' réponse).
     *
     * @return array{score: int, total: int, details: list<array{question: string, reponse: string, bonneReponse: string, juste: bool, explication: string}>}
     */
    public static function connaissances(array $reponses): array
    {
        $details = [];
        foreach (self::questionsPosees($reponses) as $cle => $question) {
            if (! isset($question['bonne'], $reponses[$cle])) {
                continue;
            }
            $details[] = [
                'question' => $question['label'],
                'reponse' => $question['options'][$reponses[$cle]]['label'],
                'bonneReponse' => $question['options'][$question['bonne']]['label'],
                'juste' => $reponses[$cle] === $question['bonne'],
                'explication' => $question['explication'] ?? '',
            ];
        }

        return [
            'score' => count(array_filter($details, fn ($d) => $d['juste'])),
            'total' => count($details),
            'details' => $details,
        ];
    }
}
