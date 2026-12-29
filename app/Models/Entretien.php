<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Vidange, freins... sur une voiture
class Entretien extends Model
{
    // Nom de la table et de sa clé primaire
    protected $table = 'entretien';
    protected $primaryKey = 'id_entretien';
    // Pas de colonnes created_at et updated_at
    public $timestamps = false;
    // Colonnes qu'on peut remplir avec create() et update()
    protected $fillable = ['date_entretien', 'description', 'cout', 'id_voiture'];
}
