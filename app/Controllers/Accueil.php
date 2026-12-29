<?php

namespace App\Controllers;

use App\Models\Client;
use App\Models\Reservation;
use App\Models\Voiture;

class Accueil
{
    // Les trois chiffres de l'accueil
    public function index()
    {
        return view('accueil', [
            'voituresDisponibles' => Voiture::where('statut', 'disponible')->count(),
            'locationsEnCours' => Reservation::where('statut', 'confirmée')->count(),
            'nombreClients' => Client::count(),
        ]);
    }
}
