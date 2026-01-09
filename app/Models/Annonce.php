<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Annonce extends Model
{
    use HasFactory;

    protected $fillable = ['titre', 'description', 'prix', 'type'];

    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }
}
