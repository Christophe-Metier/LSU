<?php

namespace App\Http\Controllers;

use App\Models\TypeOrganisation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Inscription d'un PARTICULIER ou d'une ORGANISATION.
 * Les ADMINISTRATEURS ne s'inscrivent pas eux-mêmes.
 */
class RegisterController extends Controller
{
    private const TELEPHONE = 'regex:/^[0-9 +().-]{6,20}$/';

    private const MESSAGES = [
        'type.required' => 'Choisis un type de compte.',
        'type.in' => 'Choisis un type de compte.',
        'required' => 'Ce champ est obligatoire.',
        'email.email' => 'Cette adresse email n\'est pas valide.',
        'email.unique' => 'Un compte existe déjà avec cet email.',
        'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
        'password.min' => 'Le mot de passe doit faire au moins 8 caractères.',
        'regex' => 'Ce numéro de téléphone n\'est pas valide.',
        'organisation_nom.unique' => 'Une organisation porte déjà ce nom.',
        'organisation_telephone.unique' => 'Ce numéro est déjà utilisé par une organisation.',
        'type_organisation_id.exists' => 'Choisis un type d\'organisation dans la liste.',
        'integer' => 'Indique un nombre.',
        'max' => 'Ce champ est trop long.',
    ];

    public function show(): View
    {
        return view('auth.register', [
            'typesOrganisation' => TypeOrganisation::orderBy('type_organisation_nom')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:particulier,organisation'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],

            // Questions pour un particulier
            'particulier_prenom' => ['exclude_unless:type,particulier', 'required', 'string', 'max:64'],
            'particulier_nom' => ['exclude_unless:type,particulier', 'required', 'string', 'max:64'],
            'particulier_telephone' => ['exclude_unless:type,particulier', 'required', self::TELEPHONE],
            'particulier_recherche' => ['exclude_unless:type,particulier', 'boolean'],

            // Questions pour une organisation
            'organisation_nom' => ['exclude_unless:type,organisation', 'required', 'string', 'max:128', 'unique:organisations,organisation_nom'],
            'organisation_telephone' => ['exclude_unless:type,organisation', 'required', self::TELEPHONE, 'unique:organisations,organisation_telephone'],
            'type_organisation_id' => ['exclude_unless:type,organisation', 'required', 'exists:type_organisations,id'],

            // Adresse (commune aux deux)
            'adresse_numero' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'adresse_rue' => ['nullable', 'string', 'max:128'],
            'adresse_complement' => ['nullable', 'string', 'max:64'],
            'adresse_code_postal' => ['required', 'string', 'max:10'],
            'adresse_ville' => ['required', 'string', 'max:64'],
            'adresse_pays' => ['required', 'string', 'max:64'],
        ], self::MESSAGES);

        $adresse = collect($data)->only([
            'adresse_numero', 'adresse_rue', 'adresse_complement',
            'adresse_code_postal', 'adresse_ville', 'adresse_pays',
        ])->all();

        $user = DB::transaction(function () use ($data, $adresse, $request) {
            if ($data['type'] === 'particulier') {
                $user = User::create([
                    'name' => $data['particulier_prenom'].' '.$data['particulier_nom'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                ]);

                $particulier = $user->particulier()->create([
                    'particulier_prenom' => $data['particulier_prenom'],
                    'particulier_nom' => $data['particulier_nom'],
                    'particulier_telephone' => $data['particulier_telephone'],
                    'particulier_recherche' => $request->boolean('particulier_recherche'),
                ]);
                $particulier->adresses()->create($adresse);

                return $user;
            }

            $user = User::create([
                'name' => $data['organisation_nom'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            $organisation = $user->organisation()->create([
                'organisation_nom' => $data['organisation_nom'],
                'organisation_telephone' => $data['organisation_telephone'],
                'type_organisation_id' => $data['type_organisation_id'],
            ]);
            $organisation->adresses()->create($adresse);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        // Retour vers la page demandée avant l'inscription (ex. : résultat du questionnaire), sinon le compte.
        return redirect()->intended(route('compte'))->with('status', 'Bienvenue ! Ton compte est créé.');
    }
}
