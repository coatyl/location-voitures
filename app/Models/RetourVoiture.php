<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Ce qu'on note quand la voiture revient
class RetourVoiture extends Model
{
    // Nom de la table et de sa clé primaire
    protected $table = 'retour_voiture';
    protected $primaryKey = 'id_retour';
    // Pas de colonnes created_at et updated_at
    public $timestamps = false;
    // Colonnes qu'on peut remplir avec create() et update()
    protected $fillable = ['date_retour', 'kilometrage_retour', 'etat_voiture', 'frais_supplementaires', 'id_contrat'];
}
