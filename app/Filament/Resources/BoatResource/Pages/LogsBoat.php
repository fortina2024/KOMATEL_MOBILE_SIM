<?php

namespace App\Filament\Resources\BoatResource\Pages;

use App\Filament\Resources\BoatResource;
use Filament\Resources\Pages\Page;
use Filament\Tables\Table;

class LogsBoat extends Page
{
    protected static string $resource = BoatResource::class;

    protected static string $view = 'filament.resources.boat-resource.pages.logs-boat';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
}
