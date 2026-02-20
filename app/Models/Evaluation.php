<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'trajet_id',
        'user_id',        
        'evaluateur_id',  
        'note',           
        'commentaire',
    ];


    public function trajet()
    {
        return $this->belongsTo(Trajet::class);
    }

   
    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'passager_id');
    }

   
    public function evaluateur()
    {
        return $this->belongsTo(User::class, 'evaluateur_id');
    }
}
