<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rigs extends Model
{
    protected $fillable = [
        "nom_rig","type_rig",
    ];
    public function forage()
    {
        return $this->hasmany(Forage::class);
    }
}
