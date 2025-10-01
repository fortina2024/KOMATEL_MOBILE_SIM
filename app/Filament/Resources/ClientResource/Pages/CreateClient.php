<?php

namespace App\Filament\Resources\ClientResource\Pages;

use App\Filament\Resources\ClientResource;
use App\Models\Client;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateClient extends CreateRecord
{
    protected static string $resource = ClientResource::class;

    protected function handleRecordCreation(array $data): Client
    {
        // Étape 1 : Sauvegarder les données des répéteurs
        $contactsData = $data['contacts'] ?? [];
        $sitesData = $data['sites'] ?? [];

        // Étape 2 : Retirer les données des répéteurs du tableau principal
        // pour que Filament ne tente pas de les insérer dans la table "clients".
        unset($data['contacts'], $data['sites']);

        // Étape 3 : Créer l'enregistrement du client principal
        $client = static::getModel()::create($data);

        // Étape 4 : Sauvegarder les données des répéteurs avec la relation Eloquent
        foreach ($contactsData as $contact) {
            $client->contacts()->create($contact);
        }

        foreach ($sitesData as $site) {
            $client->sites()->create($site);
        }

        return $client;
    }
}
