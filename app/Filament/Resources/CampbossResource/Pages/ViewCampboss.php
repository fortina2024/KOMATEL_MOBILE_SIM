<?php

namespace App\Filament\Resources\CampbossResource\Pages;

use App\Filament\Resources\CampbossResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewCampboss extends ViewRecord
{
    protected static string $resource = CampbossResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
