<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'trajet_id',
        'passager_id',
        'places_reservees',
        'statut',
        'annulee_a',
        'annulee_par',
    ];

   
    protected $attributes = [
        'statut' => 'active',
    ];

    
    public function trajet()
    {
        return $this->belongsTo(Trajet::class);
    }

   
    public function passager()
    {
        return $this->belongsTo(User::class, 'passager_id');
    }

   
    public function peutAnnuler()
    {
        return $this->statut === 'active';
    }

    
    public function peutTerminer()
    {
        return $this->statut === 'active';
    }
}
