<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voiture extends Model
{
    // Nom de la table et de sa clé primaire
    protected $table = 'voiture';
    protected $primaryKey = 'id_voiture';
    // Pas de colonnes created_at et updated_at
    public $timestamps = false;
    // Colonnes qu'on peut remplir avec create() et update()
    protected $fillable = ['marque', 'modele', 'immatriculation', 'annee', 'kilometrage', 'prix_jour', 'statut', 'id_categorie'];

    // Une voiture a une seule catégorie
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'id_categorie');
    }

    // Une voiture a plusieurs réservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_voiture');
    }

    // Une voiture a plusieurs entretiens
    public function entretiens()
    {
        return $this->hasMany(Entretien::class, 'id_voiture');
    }

    // Les voitures qu'on peut louer entre deux dates
    public static function libres($debut, $fin)
    {
        return self::where('statut', '!=', 'entretien')
            ->whereDoesntHave('reservations', function ($reservation) use ($debut, $fin) {
                // Chevauchement : commence avant notre fin, finit après notre début
                $reservation->whereIn('statut', ['en attente', 'confirmée'])
                    ->where('date_debut', '<', $fin)
                    ->where('date_fin', '>', $debut);
            });
    }
}
