<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParcDeSim extends Model
{
    protected $fillable = [
        'msisdn',
        'iccid',
        'imsi',
        'active',
        'profil_sim_id',
        'operateur_id',
        'bundle_id',
        'date_activation',
        'date_mise_en_service',
    ];

    public function operateur()
    {
        return $this->belongsTo(Operateur::class);
    }

    public function profil_sim()
    {
        return $this->belongsTo(ProfilSim::class);
    }

    public function bundle()
    {
        return $this->belongsTo(Bundle::class);
    }

    public function siteClients()
    {
        return $this->hasMany(SiteClient::class);
    }
}
