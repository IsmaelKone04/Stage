<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Puits extends Model
{
    protected $fillable = [
        "nom_puits","bloc_id","localisation","latitude_tete","longitude_tete","coord_x_tete","coord_y_tete","latitude_fond","longitude_fond","coord_x_fond","coord_y_fond","Status",
    ];

    public function bloc()
    {
        return $this->belongsTo(Bloc::class);
    }

    public function forages ()
    {
        return $this->hasMany(Forage::class);
    }
    
}
