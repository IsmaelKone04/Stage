<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operateurs extends Model
{
    protected $fillable = [
        "nom",
    ];
    public function forage()
    {
        return $this->hasMany(Forage::class);
    }
}
