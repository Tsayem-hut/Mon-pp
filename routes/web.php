<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InscriptionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/inscription', [InscriptionController::class, 'create']);
Route::post('/inscription', [InscriptionController::class, 'store']);
Route::get('/inscrits', [InscriptionController::class, 'index']); // Page admin cachée

//Nouvelle Routes à ajouter
Route::get('/inscrits/{id}/edit', [InscriptionController::class, 'edit']);//Afficher form modifier
Route::put('/inscrits/{id}', [InscriptionController::class, 'update']);//Traite le modif
Route::delete('/inscrits/{id}', [InscriptionController::class, 'destroy']);//supprime

