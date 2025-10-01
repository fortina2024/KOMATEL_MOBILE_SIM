<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = [
        'nom',
        'fournisseur',
        'imei',
        'numero_serie',
        'active',
        'type_device_id',
        'parc_de_sim_id',
        'date_mise_en_service_device',
    ];

    public function parc_de_sim()
    {
        return $this->belongsTo(ParcDeSim::class);
    }

    public function type_device()
    {
        return $this->belongsTo(TypeDevice::class);
    }

    public function parcDeSims()
    {
        return $this->hasMany(ParcDeSim::class); // ou belongsToMany si c’est une pivot
    }

}
