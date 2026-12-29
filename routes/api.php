<?php

use App\Models\Voiture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// API REST : répond en JSON, sans page HTML
// GET /api/voitures : toutes les voitures
// GET /api/voitures?debut=2027-01-10&fin=2027-01-15 : les voitures libres entre ces dates
Route::get('/voitures', function (Request $request) {
    if ($request->debut && $request->fin) {
        return Voiture::libres($request->debut, $request->fin)->get();
    }

    return Voiture::all();
});

// GET /api/voitures/1 : une voiture
Route::get('/voitures/{voiture}', function (Voiture $voiture) {
    return $voiture;
});
