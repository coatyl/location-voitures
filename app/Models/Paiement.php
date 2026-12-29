<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Un contrat peut être payé en plusieurs fois
class Paiement extends Model
{
    // Nom de la table et de sa clé primaire
    protected $table = 'paiement';
    protected $primaryKey = 'id_paiement';
    // Pas de colonnes created_at et updated_at
    public $timestamps = false;
    // Colonnes qu'on peut remplir avec create() et update()
    protected $fillable = ['montant', 'date_paiement', 'mode_paiement', 'statut', 'id_contrat'];
}
