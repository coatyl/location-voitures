<?php

namespace App\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class Clients
{
    // La liste, avec un formulaire vide ou rempli (/clients?modifier=1)
    public function index(Request $request)
    {
        return view('clients', [
            'clients' => Client::orderBy('nom')->get(),
            'client' => Client::findOrNew($request->modifier),
        ]);
    }

    // Ajoute un client, ou modifie celui qui a cet id
    public function enregistrer(Request $request)
    {
        $id = $request->id_client;

        $donnees = $request->validate([
            'nom' => 'required|max:255',
            'prenom' => 'required|max:255',
            // unique, sauf pour le client qu'on modifie
            'CIN' => ['required', 'max:255', Rule::unique('client')->ignore($id, 'id_client')],
            'telephone' => 'required|max:255',
            'email' => 'nullable|email|max:255',
            'adresse' => 'nullable|max:255',
            'numero_permis' => ['required', 'max:255', Rule::unique('client')->ignore($id, 'id_client')],
        ]);

        // Pas d'id : ajoute. Id connu : modifie
        Client::updateOrCreate(['id_client' => $id], $donnees);

        return redirect('/clients')->with('message', 'Client enregistré.');
    }

    // Refusé si le client a des réservations
    public function supprimer(Client $client)
    {
        if ($client->reservations()->exists()) {
            return back()->withErrors('Ce client a des réservations, on ne peut pas le supprimer.');
        }

        $client->delete();

        return redirect('/clients')->with('message', 'Client supprimé.');
    }
}
