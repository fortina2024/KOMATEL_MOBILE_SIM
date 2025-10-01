<?php

namespace App\Filament\Resources\FournisseurDeviceResource\Pages;

use App\Filament\Resources\FournisseurDeviceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFournisseurDevice extends EditRecord
{
    protected static string $resource = FournisseurDeviceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
