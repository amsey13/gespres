<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\AgenceDirectionController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\UtilisateurController;


Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard', function () {
     return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/employes', [EmployeController::class, 'index'])->name('employes.index');
    Route::get('/employes/create', [EmployeController::class, 'create'])->name('employes.create');
    Route::post('/employes/store', [EmployeController::class, 'store'])->name('employes.store');
    Route::get('/employes/edit/{id}', [EmployeController::class, 'edit'])->name('employes.edit');
    Route::post('/employes/update/{id}', [EmployeController::class, 'update'])->name('employes.update');
    Route::post('/employes/delete/{id}', [EmployeController::class, 'destroy'])->name('employes.destroy');
    Route::get('/employes/search', [EmployeController::class, 'search'])->name('employes.search');
    Route::get('/employes/imprimer', [EmployeController::class, 'imprimerListe'])->name('employes.imprimer');

    Route::get('/agences', [AgenceDirectionController::class, 'index'])->name('agences.index');
    Route::get('/agences/create', [AgenceDirectionController::class, 'create'])->name('agences.create');
    Route::post('/agences/store', [AgenceDirectionController::class, 'store'])->name('agences.store');
    Route::get('/agences/{id}/edit', [AgenceDirectionController::class, 'edit'])->name('agences.edit');
    Route::post('/agences/{id}/update', [AgenceDirectionController::class, 'update'])->name('agences.update');
    Route::post('/agences/{id}/delete', [AgenceDirectionController::class, 'destroy'])->name('agences.destroy');
    Route::get('/agences/search', [AgenceDirectionController::class, 'search'])->name('agences.search');
    Route::get('/agences/print/pdf', [AgenceDirectionController::class, 'printPdf'])->name('agences.print.pdf');
    Route::get('/agences/{direction}', [AgenceDirectionController::class, 'showDirection'])->name('directions.details');

    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('/services/store', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/edit/{id}', [ServiceController::class, 'edit'])->name('services.edit');
    Route::post('/services/update/{id}', [ServiceController::class, 'update'])->name('services.update');
    Route::post('/services/delete/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');
    Route::get('/services/search', [ServiceController::class, 'search'])->name('services.search');
    Route::get('/services/print/pdf', [ServiceController::class, 'printPdf'])->name('services.print.pdf');

    Route::get('/presence', [PresenceController::class, 'index'])->name('presences.index');
    Route::get('/presence/scanner', [PresenceController::class, 'scanner'])->name('presences.scanner');
    Route::get('/presences/search', [PresenceController::class, 'search'])->name('presences.search');
    Route::get('/presences/print/pdf', [PresenceController::class, 'printPdf'])->name('presences.print.pdf');
    Route::get('/presences/rapport', [PresenceController::class, 'rapportParPeriode'])->name('presences.rapport');
    Route::get('/presences/rapport/pdf', [PresenceController::class, 'rapportPDF'])->name('presences.print.pdf');

    
Route::get('/users/edit/{id}', [UtilisateurController::class, 'edit'])->name('users.edit');
Route::post('/users/update/{id}', [UtilisateurController::class, 'update'])->name('users.update');
Route::get('/users/delete/{id}', [UtilisateurController::class, 'destroy'])->name('users.delete');
Route::get('/users/block/{id}', [UtilisateurController::class, 'block'])->name('users.block');
Route::get('/users/unblock/{id}', [UtilisateurController::class, 'unblock'])->name('users.unblock');

});

Route::get('/users', [UtilisateurController::class, 'index'])->name('users.index');
Route::get('/users/create', [UtilisateurController::class, 'create'])->name('users.create');
Route::post('/users/store', [UtilisateurController::class, 'store'])->name('users.store');

//Route::post('/presence/verify', [PresenceController::class, 'verifyApi'])->name('presence.verify');

Route::post('/presence/verify', [PresenceController::class, 'verifyApi'])->name('presence.verify');




require __DIR__.'/auth.php';
