<?php

namespace Tests\Feature;

use App\Models\Administrateur;
use App\Models\TypeOrganisation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function adresse(): array
    {
        return [
            'adresse_numero' => '12',
            'adresse_rue' => 'rue des Lilas',
            'adresse_code_postal' => '01000',
            'adresse_ville' => 'Bourg-en-Bresse',
            'adresse_pays' => 'France',
        ];
    }

    public function test_les_pages_publiques_s_affichent(): void
    {
        $this->get('/')->assertOk()->assertSee('Se connecter')->assertSee('Inscription');
        $this->get('/connexion')->assertOk();
        $this->get('/inscription')->assertOk();
    }

    public function test_un_particulier_peut_s_inscrire(): void
    {
        $response = $this->post('/inscription', [
            'type' => 'particulier',
            'email' => 'marie@example.com',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
            'particulier_prenom' => 'Marie',
            'particulier_nom' => 'Durand',
            'particulier_telephone' => '06 12 34 56 78',
            'particulier_recherche' => '1',
            // Questions d'organisation envoyées par erreur : elles doivent être ignorées
            'organisation_nom' => 'Ne doit pas être créée',
        ] + $this->adresse());

        $response->assertRedirect('/mon-compte');
        $this->assertAuthenticated();

        $user = User::where('email', 'marie@example.com')->firstOrFail();
        $this->assertSame('particulier', $user->role());
        $this->assertSame('Marie Durand', $user->name);
        $this->assertTrue($user->particulier->particulier_recherche);
        $this->assertSame('06 12 34 56 78', $user->particulier->particulier_telephone);
        $this->assertSame('01000', $user->particulier->adresses->first()->adresse_code_postal);
        $this->assertDatabaseCount('organisations', 0);

        $this->get('/mon-compte')->assertOk()->assertSee('Marie Durand')->assertSee('Cherche à adopter');
    }

    public function test_une_organisation_peut_s_inscrire(): void
    {
        $refuge = TypeOrganisation::create(['type_organisation_nom' => 'Refuge']);

        $this->post('/inscription', [
            'type' => 'organisation',
            'email' => 'contact@refuge.fr',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
            'organisation_nom' => 'Refuge des Collines',
            'organisation_telephone' => '01 23 45 67 89',
            'type_organisation_id' => $refuge->id,
        ] + $this->adresse())->assertRedirect('/mon-compte');

        $user = User::where('email', 'contact@refuge.fr')->firstOrFail();
        $this->assertSame('organisation', $user->role());
        $this->assertSame('Refuge', $user->organisation->typeOrganisation->type_organisation_nom);
        $this->assertCount(1, $user->organisation->adresses);
        $this->assertDatabaseCount('particuliers', 0);

        $this->get('/mon-compte')->assertSee('Refuge des Collines')->assertSee('Refuge');
    }

    public function test_les_questions_obligatoires_dependent_du_type(): void
    {
        // Particulier sans prénom/nom/téléphone
        $this->post('/inscription', [
            'type' => 'particulier',
            'email' => 'a@example.com',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
        ] + $this->adresse())
            ->assertSessionHasErrors(['particulier_prenom', 'particulier_nom', 'particulier_telephone'])
            ->assertSessionDoesntHaveErrors(['organisation_nom', 'type_organisation_id']);

        // Organisation sans nom/type/téléphone
        $this->post('/inscription', [
            'type' => 'organisation',
            'email' => 'b@example.com',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
        ] + $this->adresse())
            ->assertSessionHasErrors(['organisation_nom', 'type_organisation_id', 'organisation_telephone'])
            ->assertSessionDoesntHaveErrors(['particulier_prenom']);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_on_ne_peut_pas_s_inscrire_administrateur(): void
    {
        $this->post('/inscription', [
            'type' => 'administrateur',
            'email' => 'pirate@example.com',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
        ] + $this->adresse())->assertSessionHasErrors('type');

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('administrateurs', 0);
    }

    public function test_email_deja_utilise_refuse(): void
    {
        User::factory()->create(['email' => 'pris@example.com']);

        $this->post('/inscription', [
            'type' => 'particulier',
            'email' => 'pris@example.com',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
            'particulier_prenom' => 'A',
            'particulier_nom' => 'B',
            'particulier_telephone' => '0612345678',
        ] + $this->adresse())->assertSessionHasErrors('email');
    }

    public function test_connexion_et_deconnexion(): void
    {
        $user = User::factory()->create(['email' => 'jean@example.com', 'password' => 'motdepasse123']);

        $this->post('/connexion', ['email' => 'jean@example.com', 'password' => 'mauvais'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/connexion', ['email' => 'jean@example.com', 'password' => 'motdepasse123'])
            ->assertRedirect('/mon-compte');
        $this->assertAuthenticatedAs($user);

        $this->post('/deconnexion')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_mon_compte_reserve_aux_connectes(): void
    {
        $this->get('/mon-compte')->assertRedirect('/connexion');
    }

    public function test_un_connecte_est_redirige_depuis_connexion(): void
    {
        $user = User::factory()->create();
        Administrateur::create(['user_id' => $user->id]);

        $this->actingAs($user)->get('/connexion')->assertRedirect('/mon-compte');
        $this->actingAs($user)->get('/mon-compte')->assertSee('Administrateur');
    }
}
