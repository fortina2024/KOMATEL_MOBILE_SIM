<?php

namespace App\Filament\Resources\DeviceResource\Pages;

use App\Filament\Imports\DeviceImporter;
use App\Filament\Resources\DeviceResource;
use Filament\Actions;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListDevices extends ListRecords
{
    protected static string $resource = DeviceResource::class;

    protected function getHeaderActions(): array
    {

        return [
            ImportAction::make('importDevices')
                ->importer(DeviceImporter::class)
                ->label('Import')
                ->icon('heroicon-o-arrow-up-on-square'),

            Actions\CreateAction::make(),
        ];
    }
}
