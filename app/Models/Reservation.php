<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Le lien entre un client et une voiture, avec des dates
class Reservation extends Model
{
    // Nom de la table et de sa clé primaire
    protected $table = 'reservation';
    protected $primaryKey = 'id_reservation';
    // Pas de colonnes created_at et updated_at
    public $timestamps = false;
    // Colonnes qu'on peut remplir avec create() et update()
    protected $fillable = ['date_debut', 'date_fin', 'statut', 'montant_estime', 'id_client', 'id_voiture'];

    // belongsTo : la clé étrangère est dans cette table
    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client');
    }

    // Une réservation concerne une seule voiture
    public function voiture()
    {
        return $this->belongsTo(Voiture::class, 'id_voiture');
    }

    // hasOne : un seul contrat par réservation
    public function contrat()
    {
        return $this->hasOne(ContratLocation::class, 'id_reservation');
    }

    // Prix de la location + frais du retour - paiements déjà faits
    public function resteAPayer()
    {
        // ?? 0 : pas encore de retour, donc pas de frais
        $frais = $this->contrat->retour->frais_supplementaires ?? 0;
        $paye = $this->contrat->paiements->sum('montant');

        return round($this->montant_estime + $frais - $paye, 2);
    }
}
