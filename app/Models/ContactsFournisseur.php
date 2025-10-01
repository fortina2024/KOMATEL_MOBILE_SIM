<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactsFournisseur extends Model
{
    use HasFactory;
    
    protected $fillable=[
        'nom_fournisseur_devices','postnom','prenom','sexe','fonction','telephone','email','fournisseur_device_id'
    ];
    
    public function fournisseur()
    {
        return $this->belongsTo(FournisseurDevice::class);
    }
}
