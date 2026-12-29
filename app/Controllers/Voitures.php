<?php

namespace App\Controllers;

use App\Models\Categorie;
use App\Models\Voiture;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class Voitures
{
    // La liste, avec un formulaire vide ou rempli (/voitures?modifier=1)
    public function index(Request $request)
    {
        return view('voitures', [
            'voitures' => Voiture::with('categorie', 'entretiens')->orderBy('marque')->get(),
            'categories' => Categorie::all(),
            'voiture' => Voiture::findOrNew($request->modifier),
        ]);
    }

    // Ajoute une voiture, ou modifie celle qui a cet id
    public function enregistrer(Request $request)
    {
        $id = $request->id_voiture;

        $donnees = $request->validate([
            'marque' => 'required|max:255',
            'modele' => 'required|max:255',
            // unique, sauf pour la voiture qu'on modifie
            'immatriculation' => ['required', 'max:255', Rule::unique('voiture')->ignore($id, 'id_voiture')],
            'annee' => 'required|integer|between:1950,2100',
            'kilometrage' => 'required|integer|min:0',
            'prix_jour' => 'required|numeric|between:1,99999',
            'statut' => 'required|in:disponible,louée,entretien',
            'id_categorie' => 'required|exists:categorie,id_categorie',
        ]);

        // Pas d'id : ajoute. Id connu : modifie
        Voiture::updateOrCreate(['id_voiture' => $id], $donnees);

        return redirect('/voitures')->with('message', 'Voiture enregistrée.');
    }

    // Refusé si la voiture a des réservations
    public function supprimer(Voiture $voiture)
    {
        if ($voiture->reservations()->exists()) {
            return back()->withErrors('Cette voiture a des réservations, on ne peut pas la supprimer.');
        }

        $voiture->delete();

        return redirect('/voitures')->with('message', 'Voiture supprimée.');
    }

    // L'entretien est lié à cette voiture
    public function ajouterEntretien(Request $request, Voiture $voiture)
    {
        $voiture->entretiens()->create($request->validate([
            'date_entretien' => 'required|date',
            'description' => 'required|max:255',
            'cout' => 'required|numeric|between:0,9999999',
        ]));

        return redirect('/voitures')->with('message', 'Entretien ajouté.');
    }

    // Le petit formulaire en bas de la page
    public function ajouterCategorie(Request $request)
    {
        Categorie::create($request->validate([
            'nom_categorie' => 'required|max:255|unique:categorie',
            'description' => 'nullable|max:255',
        ]));

        return redirect('/voitures')->with('message', 'Catégorie ajoutée.');
    }
}
