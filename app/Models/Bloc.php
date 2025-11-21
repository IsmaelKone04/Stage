<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bloc extends Model
{
    protected $fillable = [
        "nom_blocs",
    ];

    public function puits()
    {
        return $this->hasMany(Puits::class);
    }

    // Accesseur pour obtenir le nombre réel de puits
    public function getNbPuitsAttribute()
    {
        return $this->puits()->count();
    }
}
