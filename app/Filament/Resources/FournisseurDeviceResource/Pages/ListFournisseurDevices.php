<?php

namespace App\Filament\Resources\FournisseurDeviceResource\Pages;

use App\Filament\Resources\FournisseurDeviceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFournisseurDevices extends ListRecords
{
    protected static string $resource = FournisseurDeviceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
