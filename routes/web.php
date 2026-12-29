<?php

use App\Controllers\Accueil;
use App\Controllers\Clients;
use App\Controllers\Reservations;
use App\Controllers\Voitures;
use Illuminate\Support\Facades\Route;

// get : afficher, post : envoyer, delete : supprimer
// Adresse, puis contrôleur et méthode
Route::get('/', [Accueil::class, 'index']);

Route::get('/voitures', [Voitures::class, 'index']);
Route::post('/voitures', [Voitures::class, 'enregistrer']);
Route::delete('/voitures/{voiture}', [Voitures::class, 'supprimer']);
Route::post('/voitures/{voiture}/entretiens', [Voitures::class, 'ajouterEntretien']);
Route::post('/categories', [Voitures::class, 'ajouterCategorie']);

Route::get('/clients', [Clients::class, 'index']);
Route::post('/clients', [Clients::class, 'enregistrer']);
Route::delete('/clients/{client}', [Clients::class, 'supprimer']);

Route::get('/reservations', [Reservations::class, 'index']);
Route::post('/reservations', [Reservations::class, 'reserver']);
Route::post('/reservations/{reservation}/annuler', [Reservations::class, 'annuler']);
Route::post('/reservations/{reservation}/contrat', [Reservations::class, 'signerContrat']);
Route::post('/reservations/{reservation}/paiement', [Reservations::class, 'payer']);
Route::post('/reservations/{reservation}/retour', [Reservations::class, 'rendreVoiture']);
