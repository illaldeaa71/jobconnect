<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OffreController;
use App\Http\Controllers\CandidatureController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $offresRecentes = \App\Models\Offre::active()->recent()->take(6)->get();
    return view('home', compact('offresRecentes'));
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login']);

    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register']);
});

Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Offres publiques
|--------------------------------------------------------------------------
*/

Route::get('/offres', [OffreController::class, 'index'])->name('offres.index');
Route::get('/offres/{offre}', [OffreController::class, 'show'])->name('offres.show');

/*
|--------------------------------------------------------------------------
| Candidat
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:candidat'])->group(function () {

    Route::get('/mon-espace', [CandidatureController::class, 'mesCandidatures'])
        ->name('candidat.dashboard');

    Route::post('/offres/{offre}/postuler', [CandidatureController::class, 'store'])
        ->name('candidatures.store');

    Route::delete('/candidatures/{candidature}', [CandidatureController::class, 'destroy'])
        ->name('candidatures.destroy');
});

/*
|--------------------------------------------------------------------------
| Recruteur
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:recruteur'])->group(function () {

    Route::get('/recruteur/tableau-de-bord', function () {
        $offres = auth()->user()->offres()->withCount('candidatures')->latest()->get();
        return view('recruteur.dashboard', compact('offres'));
    })->name('recruteur.dashboard');

    // ✅ CREATE OFFER (FIXED 404 HERE)
    Route::get('/recruteur/offres/create', [OffreController::class, 'create'])
        ->name('offres.create');

    Route::post('/recruteur/offres', [OffreController::class, 'store'])
        ->name('offres.store');

    Route::get('/recruteur/offres/{offre}/modifier', [OffreController::class, 'edit'])
        ->name('offres.edit');

    Route::put('/recruteur/offres/{offre}', [OffreController::class, 'update'])
        ->name('offres.update');

    Route::delete('/recruteur/offres/{offre}', [OffreController::class, 'destroy'])
        ->name('offres.destroy');

    Route::get('/recruteur/offres/{offre}/candidatures', [CandidatureController::class, 'candidaturesRecues'])
        ->name('recruteur.candidatures');

    Route::patch('/candidatures/{candidature}/statut', [CandidatureController::class, 'updateStatut'])
        ->name('candidatures.statut');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/tableau-de-bord', [AdminController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/utilisateurs', [AdminController::class, 'users'])
        ->name('users');

    Route::patch('/utilisateurs/{user}/role', [AdminController::class, 'updateRole'])
        ->name('users.role');

    Route::delete('/utilisateurs/{user}', [AdminController::class, 'destroyUser'])
        ->name('users.destroy');

    Route::get('/offres', [AdminController::class, 'offres'])
        ->name('offres');

    Route::patch('/offres/{offre}/toggle', [AdminController::class, 'toggleOffre'])
        ->name('offres.toggle');

    Route::delete('/offres/{offre}', [AdminController::class, 'destroyOffre'])
        ->name('offres.destroy');
});