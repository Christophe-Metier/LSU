<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CompteController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user()->load([
            'particulier.adresses',
            'organisation.adresses',
            'organisation.typeOrganisation',
            'administrateur',
        ]);

        return view('compte', ['user' => $user, 'role' => $user->role()]);
    }
}
