<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactOperateur extends Model
{
    use HasFactory;
    
    protected $fillable=[
        'nom_agent','postnom','prenom','sexe','fonction','telephone','email','operateur_id'
    ];
    
    public function operateur()
    {
        return $this->belongsTo(Operateur::class);
    }
}
