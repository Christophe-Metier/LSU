<?php

namespace Tests\Feature;

use App\Models\Race;
use App\Models\User;
use App\Support\ConseilRaces;
use App\Support\Questionnaire;
use App\Support\QuestionnaireEspece;
use App\Support\Sensibilisation;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuestionnaireTest extends TestCase
{
    use RefreshDatabase;

    /** Par défaut on est connecté : le résultat n'est visible qu'avec un compte. */
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private function deconnecter(): void
    {
        $this->app['auth']->forgetGuards();
    }

    /** Réponses du questionnaire 4 (sans préférence) pour chaque profil. */
    private const PROFIL_CHIEN = [
        'logement' => 'jardin', 'temps' => 'beaucoup', 'absence' => 'court', 'rythme' => 'sportif',
        'budget' => 'grand', 'foyer' => 'enfants', 'allergie' => 'non', 'relation' => 'aventure',
    ];

    private const PROFIL_CHAT = [
        'logement' => 'balcon', 'temps' => 'moyen', 'absence' => 'moyen', 'rythme' => 'casanier',
        'budget' => 'moyen', 'foyer' => 'seul', 'allergie' => 'non', 'relation' => 'independant',
    ];

    private const PROFIL_NAC = [
        'logement' => 'appartement', 'temps' => 'peu', 'absence' => 'long', 'rythme' => 'casanier',
        'budget' => 'petit', 'foyer' => 'adultes', 'allergie' => 'oui', 'relation' => 'douceur',
    ];

    private function sansPreference(array $profil): array
    {
        return ['espece' => 'sans_preference'] + $profil;
    }

    public function test_la_premiere_question_et_ses_reponses_suivent_la_maquette(): void
    {
        $q = Questionnaire::premiereQuestion();

        $this->assertSame('Quelle espèce souhaitez-vous adopter ?', $q['label']);
        $this->assertSame(['Chien', 'Chat', 'NAC', 'Sans préférence'], array_column($q['options'], 'label'));
        $this->assertSame(['chien', 'chat', 'nac', 'sans_preference'], array_keys(Questionnaire::parcours()));
    }

    public function test_le_bouton_de_la_landing_mene_au_questionnaire(): void
    {
        $this->get('/')->assertSee(route('questionnaire'), false);
    }

    public function test_le_questionnaire_commence_par_la_question_espece(): void
    {
        $this->get('/questionnaire')
            ->assertOk()
            ->assertSeeInOrder(['Quelle espèce souhaitez-vous adopter ?', 'Chien', 'Chat', 'NAC', 'Sans préférence']);
    }

    public function test_le_questionnaire_est_integre_a_la_landing(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSee('id="quiz-dialog"', false);
        $response->assertSee('Quelle espèce souhaitez-vous adopter ?');
        foreach (QuestionnaireEspece::questions() as $question) {
            $response->assertSee($question['label']);
        }
    }

    public function test_sans_preference_recommande_la_bonne_espece(): void
    {
        $this->assertSame('chien', array_key_first(QuestionnaireEspece::resultat(self::PROFIL_CHIEN)));
        $this->assertSame('chat', array_key_first(QuestionnaireEspece::resultat(self::PROFIL_CHAT)));
        $this->assertSame('nac', array_key_first(QuestionnaireEspece::resultat(self::PROFIL_NAC)));

        $this->post('/questionnaire', $this->sansPreference(self::PROFIL_CHAT))
            ->assertOk()
            ->assertSee('Un chat semble fait pour vous')
            ->assertSee('Votre compatibilité avec chaque espèce');
    }

    public function test_les_pourcentages_restent_entre_0_et_100(): void
    {
        foreach ([self::PROFIL_CHIEN, self::PROFIL_CHAT, self::PROFIL_NAC] as $profil) {
            foreach (QuestionnaireEspece::resultat($profil) as $pourcentage) {
                $this->assertGreaterThanOrEqual(0, $pourcentage);
                $this->assertLessThanOrEqual(100, $pourcentage);
            }
        }
        $this->assertSame(100, QuestionnaireEspece::resultat(self::PROFIL_CHIEN)['chien']);
    }

    /** Répond à la première option de chaque question posée du parcours. */
    private function reponsesParDefaut(string $espece, array $forcees = []): array
    {
        $reponses = ['espece' => $espece] + $forcees;
        foreach (Questionnaire::parcours()[$espece]['questions'] as $cle => $question) {
            if (array_key_exists($cle, $reponses) || ! Questionnaire::estPosee($question, $reponses)) {
                continue;
            }
            $premiere = array_key_first($question['options']);
            $reponses[$cle] = empty($question['multiple']) ? $premiere : [$premiere];
        }

        return $reponses;
    }

    public function test_choisir_une_espece_mene_a_son_parcours(): void
    {
        foreach (['chien' => 'un chien', 'chat' => 'un chat', 'nac' => 'un nac'] as $espece => $texte) {
            $this->post('/questionnaire', $this->reponsesParDefaut($espece))
                ->assertOk()
                ->assertSee('Vous souhaitez adopter '.$texte)
                ->assertDontSee('Votre compatibilité avec chaque espèce');
        }
    }

    public function test_les_questionnaires_chien_et_chat_suivent_les_maquettes(): void
    {
        $chien = Questionnaire::parcours()['chien']['questions'];
        $chat = Questionnaire::parcours()['chat']['questions'];

        $this->assertCount(16, $chien);
        $this->assertCount(11, $chat);
        $this->assertSame('Quel âge de chien recherchez-vous ?', reset($chien)['label']);
        $this->assertSame('Êtes-vous prêt(e) à accueillir un chien et à vous engager auprès de lui pour toute sa vie ?', end($chien)['label']);
        $this->assertSame('Quel âge de chat recherchez-vous ?', reset($chat)['label']);
        $this->assertSame('Avez-vous déjà eu un chat ?', end($chat)['label']);
    }

    public function test_l_entretien_du_pelage_n_est_demande_que_pour_le_poil_long(): void
    {
        // Poil court : la question d'entretien n'est pas posée.
        $this->post('/questionnaire', $this->reponsesParDefaut('chien', ['chien_poil' => 'court']))
            ->assertOk()
            ->assertDontSee('Quel entretien du pelage');

        // Poil long sans réponse sur l'entretien : refusé.
        $reponses = $this->reponsesParDefaut('chien', ['chien_poil' => 'long']);
        unset($reponses['chien_entretien']);
        $this->from('/questionnaire')->post('/questionnaire', $reponses)->assertSessionHasErrors('chien_entretien');

        // Poil long avec entretien : accepté et récapitulé.
        $this->post('/questionnaire', $this->reponsesParDefaut('chat', ['chat_pelage' => 'long', 'chat_entretien' => 'hebdomadaire']))
            ->assertOk()
            ->assertSee('Quel entretien du pelage')
            ->assertSee('Hebdomadaire');
    }

    public function test_plusieurs_temperaments_peuvent_etre_choisis(): void
    {
        $this->post('/questionnaire', $this->reponsesParDefaut('chat', ['chat_temperament' => ['calme', 'affectueux']]))
            ->assertOk()
            ->assertSee('Calme, Affectueux');

        $this->from('/questionnaire')
            ->post('/questionnaire', $this->reponsesParDefaut('chat', ['chat_temperament' => []]))
            ->assertSessionHasErrors('chat_temperament');

        $this->from('/questionnaire')
            ->post('/questionnaire', $this->reponsesParDefaut('chat', ['chat_temperament' => ['calme', 'feroce']]))
            ->assertSessionHasErrors('chat_temperament.1');
    }

    public function test_les_questions_des_autres_parcours_ne_sont_pas_exigees(): void
    {
        // Parcours « chien » : les 8 questions du questionnaire 4 ne sont pas demandées.
        $this->post('/questionnaire', ['espece' => 'chien'])->assertSessionDoesntHaveErrors(array_keys(QuestionnaireEspece::questions()));
    }

    public function test_depuis_la_landing_seul_le_bloc_resultat_est_renvoye(): void
    {
        $response = $this->post('/questionnaire', $this->sansPreference(self::PROFIL_NAC), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertSee('Un NAC semble fait pour vous');

        $response->assertDontSee('<html', false);
        $response->assertDontSee('class="navbar"', false);
    }

    public function test_depuis_la_landing_une_reponse_manquante_renvoie_422(): void
    {
        $reponses = $this->sansPreference(self::PROFIL_CHAT);
        unset($reponses['relation']);

        $this->postJson('/questionnaire', $reponses, ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('relation');
    }

    public function test_une_reponse_manquante_ou_inventee_est_refusee(): void
    {
        $this->from('/questionnaire')->post('/questionnaire', [])
            ->assertSessionHasErrors('espece');

        $this->from('/questionnaire')->post('/questionnaire', ['espece' => 'dragon'])
            ->assertSessionHasErrors('espece');

        $reponses = $this->sansPreference(self::PROFIL_CHIEN);
        unset($reponses['budget']);
        $reponses['logement'] = 'chateau';

        $this->from('/questionnaire')
            ->post('/questionnaire', $reponses)
            ->assertRedirect('/questionnaire')
            ->assertSessionHasErrors(['budget', 'logement']);
    }

    public function test_les_races_conseillees_suivent_la_taille_et_le_poil(): void
    {
        $this->seed(DemoSeeder::class);

        $reponses = $this->reponsesParDefaut('chien', ['chien_taille' => 'petit', 'chien_poil' => 'court']);
        $races = ConseilRaces::pour('chien', $reponses);

        // Toutes les races de chien sont classées, les plus proches en premier.
        $this->assertCount(Race::where('race_espece', 'chien')->count(), $races);
        $this->assertGreaterThan(ConseilRaces::NOMBRE, count($races));
        $this->assertSame(100, $races[0]['pourcentage']);
        $this->assertSame('Bouledogue Français', $races[0]['race']->race_nom);
        $this->assertSame(['Gabarit petit' => true, 'Poil court' => true], $races[0]['criteres']);
        $this->assertTrue(collect($races)->every(fn ($r) => $r['race']->race_espece === 'chien'));

        $this->post('/questionnaire', $reponses)
            ->assertOk()
            ->assertSee('Les races qui vous correspondent')
            ->assertSee('Bouledogue Français')
            ->assertDontSee('Maine Coon');
    }

    public function test_un_chat_a_poil_long_est_conseille_en_premier(): void
    {
        $this->seed(DemoSeeder::class);

        $races = ConseilRaces::pour('chat', $this->reponsesParDefaut('chat', ['chat_pelage' => 'long', 'chat_entretien' => 'quotidien']));

        // Les chats à poil long passent devant ceux à poil court.
        $this->assertSame('long', $races[0]['race']->race_type_poil);
        $this->assertSame('court', end($races)['race']->race_type_poil);
    }

    public function test_sans_preference_conseille_des_races_de_l_espece_recommandee(): void
    {
        $this->seed(DemoSeeder::class);

        $this->post('/questionnaire', $this->sansPreference(self::PROFIL_NAC))
            ->assertOk()
            ->assertSee('Les races qui vous correspondent')
            ->assertSee('Lapin bélier')
            ->assertDontSee('Labrador Retriever');
    }

    public function test_sans_race_en_base_le_resultat_s_affiche_quand_meme(): void
    {
        $this->post('/questionnaire', $this->reponsesParDefaut('chien'))
            ->assertOk()
            ->assertDontSee('Les races qui vous correspondent');
    }

    public function test_on_previent_quand_un_chat_correspondrait_mieux_qu_un_chien(): void
    {
        // Maison sans jardin, absent 4 à 8 h, avec des adultes : profil plutôt « chat ».
        $reponses = $this->reponsesParDefaut('chien', [
            'chien_logement' => 'maison_sans_jardin', 'chien_absence' => '4_8h',
            'chien_foyer' => ['adultes'],
        ]);

        $sensibilisation = Sensibilisation::pour('chien', $reponses);

        $this->assertSame('chat', $sensibilisation['espece']);
        $this->assertGreaterThan($sensibilisation['pourcentageChoix'], $sensibilisation['pourcentage']);
        $this->assertContains('Maison sans jardin', array_column($sensibilisation['raisons'], 'reponse'));

        $this->post('/questionnaire', $reponses)
            ->assertOk()
            ->assertSee('Et si un chat vous correspondait mieux ?')
            ->assertSee('Vous souhaitez adopter un chien');
    }

    public function test_aucun_message_quand_le_choix_correspond_au_mode_de_vie(): void
    {
        $reponses = $this->reponsesParDefaut('chien', [
            'chien_logement' => 'maison_avec_jardin', 'chien_absence' => 'moins_4h',
            'chien_foyer' => ['enfants'],
        ]);

        $this->assertNull(Sensibilisation::pour('chien', $reponses));
        $this->post('/questionnaire', $reponses)->assertOk()->assertDontSee('vous correspondait mieux');
    }

    public function test_pas_de_sensibilisation_pour_sans_preference(): void
    {
        $this->assertNull(Sensibilisation::pour('sans_preference', self::PROFIL_CHAT));
        $this->post('/questionnaire', $this->sansPreference(self::PROFIL_NAC))->assertOk()->assertDontSee('vous correspondait mieux');
    }

    public function test_un_visiteur_doit_creer_un_compte_avant_de_voir_son_resultat(): void
    {
        $this->deconnecter();
        $reponses = $this->sansPreference(self::PROFIL_CHAT);

        // Depuis la landing (modale) : écran « Plus qu'une étape » à la place du résultat.
        $this->post('/questionnaire', $reponses, ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertSee("Plus qu'une étape", false)
            ->assertSee(route('register'))
            ->assertDontSee('Un chat semble fait pour vous')
            ->assertSessionHas('questionnaire.reponses', $reponses);

        // Sans JavaScript : redirection vers l'inscription.
        $this->post('/questionnaire', $reponses)->assertRedirect(route('register'));
        $this->get(route('register'))->assertSee('ton résultat au questionnaire');
    }

    public function test_apres_connexion_le_visiteur_retrouve_son_resultat(): void
    {
        $this->deconnecter();
        User::factory()->create(['email' => 'adoptant@example.com', 'password' => 'motdepasse123']);

        $this->post('/questionnaire', $this->sansPreference(self::PROFIL_CHAT), ['X-Requested-With' => 'XMLHttpRequest']);

        $this->post('/connexion', ['email' => 'adoptant@example.com', 'password' => 'motdepasse123'])
            ->assertRedirect(route('questionnaire.mon-resultat'));

        $this->get(route('questionnaire.mon-resultat'))
            ->assertOk()
            ->assertSee('Un chat semble fait pour vous');
    }

    public function test_la_page_mon_resultat_est_protegee(): void
    {
        // Connecté mais sans questionnaire rempli : retour au questionnaire.
        $this->get(route('questionnaire.mon-resultat'))->assertRedirect(route('questionnaire'));

        $this->deconnecter();
        $this->get(route('questionnaire.mon-resultat'))->assertRedirect('/connexion');
    }

    public function test_le_questionnaire_nac_reprend_les_themes_du_chien(): void
    {
        $nac = Questionnaire::parcours()['nac']['questions'];

        $this->assertCount(14, $nac);
        foreach (['nac_age', 'nac_sexe', 'nac_entretien', 'nac_temperament', 'nac_logement', 'nac_absence', 'nac_foyer', 'nac_budget', 'nac_experience'] as $cle) {
            $this->assertArrayHasKey($cle, $nac);
        }
    }

    public function test_la_question_de_vie_en_groupe_depend_du_nac_choisi(): void
    {
        $poser = fn (string $type) => array_keys(Questionnaire::questionsPosees(['espece' => 'nac', 'nac_type' => $type]));

        $this->assertContains('nac_groupe', $poser('lapin'));
        $this->assertContains('nac_groupe', $poser('sans_preference'));
        $this->assertNotContains('nac_groupe', $poser('reptile'));
    }

    public function test_le_parcours_nac_affiche_le_recapitulatif(): void
    {
        $this->post('/questionnaire', $this->reponsesParDefaut('nac', ['nac_vacances' => 'pension']))
            ->assertOk()
            ->assertSee('Vous souhaitez adopter un nac')
            ->assertSee('Une pension ou un pet-sitter NAC');
    }

    public function test_les_questions_a_bonne_reponse_ont_une_reponse_valide(): void
    {
        foreach (Questionnaire::parcours() as $parcours) {
            foreach ($parcours['questions'] as $cle => $question) {
                if (isset($question['bonne'])) {
                    $this->assertArrayHasKey($question['bonne'], $question['options'], $cle);
                    $this->assertNotEmpty($question['explication'] ?? null, $cle);
                }
            }
        }
    }

    public function test_les_nouvelles_questions_chien_sont_dans_le_bon_ordre(): void
    {
        $cles = array_keys(Questionnaire::parcours()['chien']['questions']);
        $apres = fn (string $a, string $b) => $this->assertSame(array_search($a, $cles) + 1, array_search($b, $cles), "$b doit suivre $a");

        $apres('chien_temperament', 'chien_sorties');
        $apres('chien_sorties', 'chien_foyer');
        $apres('chien_absence', 'chien_repas');
        $apres('chien_repas', 'chien_budget_nourriture');
        $apres('chien_education', 'chien_budget_educateur');
        $this->assertArrayNotHasKey('seul', Questionnaire::parcours()['chien']['questions']['chien_foyer']['options']);
    }

    public function test_les_reponses_du_chien_sont_corrigees_dans_le_resultat(): void
    {
        $reponses = $this->reponsesParDefaut('chien', [
            'chien_poil' => 'long', 'chien_entretien' => 'quotidien',   // juste
            'chien_temperament' => ['calme', 'joueur'],                 // « Joueur » → question des sorties
            'chien_sorties' => 'une',                                   // faux
            'chien_education' => 'educateur',                           // « Éducateur » → question du budget
            'chien_repas' => 'deux',                                    // juste
            'chien_budget_nourriture' => '50_100',                      // juste
            'chien_budget_educateur' => 'gratuit',                      // faux
        ]);

        $connaissances = Questionnaire::connaissances($reponses);
        $this->assertSame(3, $connaissances['score']);
        $this->assertSame(5, $connaissances['total']);

        $this->post('/questionnaire', $reponses)
            ->assertOk()
            ->assertSee('Vos connaissances : 3 / 5')
            ->assertSee('Trois à quatre / jour')
            ->assertSee('30 à 60 € / séance');

        // Ces questions ne sont pas répétées dans « Vos réponses ».
        $this->assertArrayNotHasKey('Combien de fois par jour faut-il sortir un chien ?', Questionnaire::recapitulatif($reponses));
    }

    public function test_seul_e_n_est_plus_accepte_pour_le_chien(): void
    {
        $this->from('/questionnaire')
            ->post('/questionnaire', $this->reponsesParDefaut('chien', ['chien_foyer' => ['seul']]))
            ->assertSessionHasErrors('chien_foyer.0');
    }

    public function test_les_embranchements_du_schema_chien(): void
    {
        $poser = fn (array $r) => array_keys(Questionnaire::questionsPosees(['espece' => 'chien'] + $r));

        // Sorties : seulement si « Joueur » est coché (parmi d'autres tempéraments ou seul).
        $this->assertContains('chien_sorties', $poser(['chien_temperament' => ['calme', 'joueur']]));
        $this->assertNotContains('chien_sorties', $poser(['chien_temperament' => ['calme', 'affectueux']]));

        // Budget de l'éducateur : seulement si « Éducateur ».
        $this->assertContains('chien_budget_educateur', $poser(['chien_education' => 'educateur']));
        $this->assertNotContains('chien_budget_educateur', $poser(['chien_education' => 'moi_meme']));

        // Le budget mensuel général a disparu ; la question d'engagement termine le questionnaire.
        $this->assertArrayNotHasKey('chien_budget', Questionnaire::parcours()['chien']['questions']);
        $this->assertSame('chien_engagement', array_key_last(Questionnaire::parcours()['chien']['questions']));
    }

    public function test_sans_joueur_la_question_des_sorties_n_est_pas_exigee(): void
    {
        $reponses = $this->reponsesParDefaut('chien', ['chien_temperament' => ['calme']]);
        $this->assertArrayNotHasKey('chien_sorties', $reponses);

        $this->post('/questionnaire', $reponses)->assertOk()->assertDontSee('Combien de fois par jour faut-il sortir un chien');
    }
}
