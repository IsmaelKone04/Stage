<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RigController;
use App\Http\Controllers\BlocController;
use App\Http\Controllers\PuitsController;
use App\Http\Controllers\ForageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\OperateurController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route pour la page "À propos"
Route::get('/a-propos', function () {
    return view('a-propos');
});

// Route pour la page "Services"
Route::get('/services', function () {
    return view('services');
});

// Route pour la page "Contact"
Route::get('/contact', function () {
    return view('contact');
});

// Route pour afficher le formulaire de téléchargement (méthode GET)
Route::get('/import-documents', [DocumentController::class, 'showForm'])->name('forages.import.form');

// Route pour traiter le fichier importé (méthode POST)
Route::post('/import-documents', [DocumentController::class, 'import'])->name('forages.import');

Route::resource('forages', ForageController::class);
Route::resource('puits', PuitsController::class)->parameters([
    'puits' => 'puits'
]);

// Routes pour les Blocs
Route::get('blocs-stats', [BlocController::class, 'stats'])->name('blocs.stats');
Route::get('blocs/{bloc}/add-puits', [BlocController::class, 'showAddPuitsForm'])->name('blocs.add-puits-form');
Route::post('blocs/{bloc}/add-puits', [BlocController::class, 'addPuits'])->name('blocs.add-Puits');
Route::resource('blocs', BlocController::class);


// Routes pour les opérateurs
Route::resource('operateurs', OperateurController::class);
Route::get('operateurs/{id}/forages', [OperateurController::class, 'getForages'])->name('operateurs.forages');

// Routes pour les rigs
Route::resource('rigs', RigController::class);
Route::get('rigs/{id}/forages', [RigController::class, 'getForages'])->name('rigs.forages');
Route::get('rigs/filter/type', [RigController::class, 'filterByType'])->name('rigs.filter.by-type');

require __DIR__.'/auth.php';