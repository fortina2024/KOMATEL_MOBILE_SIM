<?php

namespace App\Filament\Resources\ClientResource\Pages;

use App\Filament\Resources\ClientResource;
use App\Models\Client;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditClient extends EditRecord
{
    protected static string $resource = ClientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    /*protected function handleRecordUpdate(array $data): Model
    {
        // On récupère l'enregistrement à partir de la méthode de la classe parente
        $record = $this->getRecord();

        // Étape 1 : Sauvegarder les données des répéteurs
        $contactsData = $data['contacts'] ?? [];
        $sitesData = $data['sites'] ?? [];

        // Étape 2 : Retirer les données des répéteurs pour l'enregistrement du client principal
        unset($data['contacts'], $data['sites']);

        // Étape 3 : Mettre à jour l'enregistrement du client
        $record->update($data);

        // Étape 4 : Mettre à jour et/ou créer les contacts
        foreach ($contactsData as $contactData) {
            $record->clientContacts()->updateOrCreate(
                ['id' => $contactData['id'] ?? null],
                $contactData
            );
        }

        // Étape 5 : Mettre à jour et/ou créer les sites
        foreach ($sitesData as $siteData) {
            $record->siteClients()->updateOrCreate(
                ['id' => $siteData['id'] ?? null],
                $siteData
            );
        }

        return $record;
    }*/
}
