<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Citadine, berline, SUV...
class Categorie extends Model
{
    // Nom de la table et de sa clé primaire
    protected $table = 'categorie';
    protected $primaryKey = 'id_categorie';
    // Pas de colonnes created_at et updated_at
    public $timestamps = false;
    // Colonnes qu'on peut remplir avec create() et update()
    protected $fillable = ['nom_categorie', 'description'];
}
