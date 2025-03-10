<?php

namespace App\Filament\Resources\FobResource\Pages;

use App\Filament\Resources\FobResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewFob extends ViewRecord
{
    protected static string $resource = FobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
