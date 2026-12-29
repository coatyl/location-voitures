<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Créé quand le client signe
class ContratLocation extends Model
{
    // Nom de la table et de sa clé primaire
    protected $table = 'contrat_location';
    protected $primaryKey = 'id_contrat';
    // Pas de colonnes created_at et updated_at
    public $timestamps = false;
    // Colonnes qu'on peut remplir avec create() et update()
    protected $fillable = ['date_signature', 'montant_caution', 'conditions', 'id_reservation'];

    // Un contrat a plusieurs paiements
    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'id_contrat');
    }

    // hasOne : un seul retour par contrat
    public function retour()
    {
        return $this->hasOne(RetourVoiture::class, 'id_contrat');
    }
}
