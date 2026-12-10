<?php

namespace Database\Seeders;

use App\Models\TypeOrganisation;
use Illuminate\Database\Seeder;

class TypeOrganisationSeeder extends Seeder
{
    /**
     * Types proposés dans le formulaire d'inscription des organisations.
     * Peut être relancé sans créer de doublons.
     */
    public function run(): void
    {
        foreach (['Refuge', 'Association', 'Fourrière', 'Famille d\'accueil', 'Clinique vétérinaire', 'Éleveur'] as $nom) {
            TypeOrganisation::firstOrCreate(['type_organisation_nom' => $nom]);
        }
    }
}
