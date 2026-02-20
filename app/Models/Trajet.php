<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trajet extends Model
{
    use HasFactory;

    protected $fillable = [
        'conducteur_id',
        'depart',
        'destination',
        'date_depart',
        'heure_depart',
        'places_disponibles',
        'prix',
         'telephone', 
        'commentaire',
        'lat',
        'lng',
        'statut',
    ];

   
    public function conducteur()
    {
        return $this->belongsTo(User::class, 'conducteur_id');
    }

  
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    
    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }
}
