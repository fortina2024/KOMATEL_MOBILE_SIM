<?php

namespace App\Filament\Resources\CampbossResource\Pages;

use App\Filament\Resources\CampbossResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCampbosses extends ListRecords
{
    protected static string $resource = CampbossResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
