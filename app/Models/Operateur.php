<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operateur extends Model
{
    protected $fillable=[
        'nom','pays','identifiant'
    ];

    public function contacts()
    {
        return $this->hasMany(ContactOperateur::class);
    }

    public function sims()
    {
        return $this->hasMany(ParcDeSim::class);
    }
}
