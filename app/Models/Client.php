<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// La personne qui loue
class Client extends Model
{
    // Nom de la table et de sa clé primaire
    protected $table = 'client';
    protected $primaryKey = 'id_client';
    // Pas de colonnes created_at et updated_at
    public $timestamps = false;
    // Colonnes qu'on peut remplir avec create() et update()
    protected $fillable = ['nom', 'prenom', 'CIN', 'telephone', 'email', 'adresse', 'numero_permis'];

    // Un client a plusieurs réservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_client');
    }
}
