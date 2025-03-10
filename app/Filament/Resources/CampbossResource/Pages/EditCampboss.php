<?php

namespace App\Filament\Resources\CampbossResource\Pages;

use App\Filament\Resources\CampbossResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCampboss extends EditRecord
{
    protected static string $resource = CampbossResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
