<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

// Un employé qui peut se connecter
// Authenticatable : un modèle que Laravel sait connecter
class User extends Authenticatable
{
    // Pas de colonnes created_at et updated_at
    public $timestamps = false;
    // Le mot de passe est haché : on ne peut pas le relire dans la base
    protected $casts = ['password' => 'hashed'];
}
