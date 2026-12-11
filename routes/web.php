<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\QuestionnaireController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing', QuestionnaireController::donneesFormulaire());
})->name('landing');

Route::get('/questionnaire', [QuestionnaireController::class, 'show'])->name('questionnaire');
Route::post('/questionnaire', [QuestionnaireController::class, 'resultat'])->name('questionnaire.resultat');
Route::get('/questionnaire/mon-resultat', [QuestionnaireController::class, 'monResultat'])
    ->middleware('auth')->name('questionnaire.mon-resultat');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/inscription', [RegisterController::class, 'show'])->name('register');
    Route::post('/inscription', [RegisterController::class, 'store'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/mon-compte', [CompteController::class, 'show'])->name('compte');
    Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');
});
