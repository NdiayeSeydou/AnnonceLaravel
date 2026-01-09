<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Commande extends Model
{
    use HasFactory;

    protected $fillable = ['annonce_id', 'nom', 'prenom', 'email', 'date_debut', 'date_fin', 'status'];

    public function annonce()
    {
        return $this->belongsTo(Annonce::class);
    }
}
