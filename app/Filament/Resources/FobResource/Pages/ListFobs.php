<?php

namespace App\Filament\Resources\FobResource\Pages;

use App\Filament\Resources\FobResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFobs extends ListRecords
{
    protected static string $resource = FobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
