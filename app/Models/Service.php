<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{

    protected $fillable=[
        'client_id','site_client_id','asset_id','device_id','user_id','date_installation','date_mise_en_service','date_desinstallation'
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function site_client() 
    {
        return $this->belongsTo(SiteClient::class);
    }
}
