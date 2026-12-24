<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

// Modèle de base pour le guard Laravel ; l'API du TP reste publique.
class User extends Authenticatable
{
    protected $hidden = ['password', 'remember_token'];
}
