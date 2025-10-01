<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientContact extends Model
{
    use HasFactory;
    
    protected $fillable=[
        'nom_contact','prenom_contact','telephone','mail','client_id'
    ];
    
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

}
