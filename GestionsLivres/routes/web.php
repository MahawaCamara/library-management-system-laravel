<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LivreController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Page d'accueil (index)
Route::get('/', [LivreController::class, 'index'])->name('livres.index');

// // Formulaire de création d’un livre
// Route::get('/livres/create', [LivreController::class, 'create'])->name('livres.create');

// // Enregistrement du nouveau livre
// Route::post('/livres', [LivreController::class, 'store'])->name('livres.store');

// // Formulaire d’édition d’un livre existant
// Route::get('/livres/{id}/edit', [LivreController::class, 'edit'])->name('livres.edit');

// // Mise à jour d’un livre existant
// Route::put('/livres/{id}', [LivreController::class, 'update'])->name('livres.update');

// // Suppression d’un livre
// Route::delete('/livres/{id}', [LivreController::class, 'destroy'])->name('livres.destroy');

Route::resource('livres', LivreController::class);
