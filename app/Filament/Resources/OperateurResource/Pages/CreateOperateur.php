<?php

namespace App\Filament\Resources\OperateurResource\Pages;

use App\Filament\Resources\OperateurResource;
use App\Models\Operateur;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateOperateur extends CreateRecord
{
    protected static string $resource = OperateurResource::class;

    protected function handleRecordCreation(array $data): Operateur
    {
        $contacts = $data['contacts'] ?? [];
        unset($data['contacts']);
    
        $operateur = Operateur::create($data);
    
        foreach ($contacts as $contactData) {
            $operateur->contacts()->create($contactData);
        }
    
        return $operateur;
    }
    
}
