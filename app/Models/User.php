<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Reservation; 
use App\Models\Trajet;
use App\Models\Evaluation;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'telephone',
        'password',
        'role',
        'moyenne_conducteur',
        'moyenne_passager',
        'nb_trajets_conducteur',
        'nb_trajets_passager',
    ];

    public function trajets()
    {
        return $this->hasMany(Trajet::class, 'conducteur_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'passager_id');
    }

    public function evaluationsRecues()
    {
        return $this->hasMany(Evaluation::class, 'user_id');
    }

    public function evaluationsFaites()
    {
        return $this->hasMany(Evaluation::class, 'evaluateur_id');
    }
}
