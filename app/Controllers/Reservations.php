<?php

namespace App\Controllers;

use App\Models\Client;
use App\Models\Reservation;
use App\Models\Voiture;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

// Une location suit cet ordre : réservation, contrat, paiements, retour
class Reservations
{
    public function index()
    {
        return view('reservations', [
            // with : charge les tables liées en une fois
            'reservations' => Reservation::with('client', 'voiture', 'contrat.paiements', 'contrat.retour')
                ->orderByDesc('date_debut')->get(),
            'clients' => Client::orderBy('nom')->get(),
        ]);
    }

    // Statut de départ : en attente
    public function reserver(Request $request)
    {
        $donnees = $request->validate([
            'id_client' => 'required|exists:client,id_client',
            'id_voiture' => 'required|exists:voiture,id_voiture',
            'date_debut' => 'required|date|after_or_equal:today',
            'date_fin' => 'required|date|after:date_debut',
        ]);

        // On revérifie ici, le JavaScript ne suffit pas
        $voiture = Voiture::libres($request->date_debut, $request->date_fin)->find($request->id_voiture);

        if (! $voiture) {
            return back()->withErrors('Cette voiture n\'est pas libre à ces dates.')->withInput();
        }

        // Prix = jours x prix par jour
        $jours = Carbon::parse($request->date_debut)->diffInDays($request->date_fin);
        $donnees['montant_estime'] = $jours * $voiture->prix_jour;

        Reservation::create($donnees);

        return redirect('/reservations')->with('message', 'Réservation ajoutée.');
    }

    // Possible seulement avant le contrat
    public function annuler(Reservation $reservation)
    {
        // 403 : action interdite à cette étape
        abort_if($reservation->statut != 'en attente', 403);

        $reservation->update(['statut' => 'annulée']);

        return redirect('/reservations')->with('message', 'Réservation annulée.');
    }

    // Le client signe et prend la voiture
    public function signerContrat(Request $request, Reservation $reservation)
    {
        abort_if($reservation->statut != 'en attente', 403);

        if ($reservation->voiture->statut != 'disponible') {
            return back()->withErrors('La voiture n\'est pas encore disponible.');
        }

        $donnees = $request->validate([
            'montant_caution' => 'required|numeric|between:0,9999999',
            'conditions' => 'nullable|max:1000',
        ]);

        $reservation->contrat()->create($donnees + ['date_signature' => today()]);
        $reservation->update(['statut' => 'confirmée']);
        $reservation->voiture->update(['statut' => 'louée']);

        return redirect('/reservations')->with('message', 'Contrat signé.');
    }

    // En plusieurs fois, sans dépasser le reste
    public function payer(Request $request, Reservation $reservation)
    {
        abort_if(! $reservation->contrat, 403);

        $donnees = $request->validate([
            'montant' => 'required|numeric|min:1|max:'.$reservation->resteAPayer(),
            'mode_paiement' => 'required|in:espèces,carte,virement',
        ]);

        $reservation->contrat->paiements()->create($donnees + ['date_paiement' => today()]);

        return redirect('/reservations')->with('message', 'Paiement ajouté.');
    }

    // La voiture redevient disponible, avec son nouveau kilométrage
    public function rendreVoiture(Request $request, Reservation $reservation)
    {
        abort_if($reservation->statut != 'confirmée', 403);

        $donnees = $request->validate([
            'kilometrage_retour' => 'required|integer|min:'.$reservation->voiture->kilometrage,
            'etat_voiture' => 'required|max:255',
            'frais_supplementaires' => 'required|numeric|between:0,9999999',
        ]);

        $reservation->contrat->retour()->create($donnees + ['date_retour' => today()]);
        $reservation->update(['statut' => 'terminée']);
        $reservation->voiture->update(['statut' => 'disponible', 'kilometrage' => $request->kilometrage_retour]);

        return redirect('/reservations')->with('message', 'Voiture rendue.');
    }
}
