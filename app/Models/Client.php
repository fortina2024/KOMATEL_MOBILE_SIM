<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory; 

    protected $fillable=[
        'nom','pays','identifiant'
    ];

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }
    
    public function contacts(): HasMany
    {
        return $this->hasMany(ClientContact::class);
    }

    public function sites(): HasMany
    {
        return $this->hasMany(SiteClient::class);
    }

}
