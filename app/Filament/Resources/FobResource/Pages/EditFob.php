<?php

namespace App\Filament\Resources\FobResource\Pages;

use App\Filament\Resources\FobResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFob extends EditRecord
{
    protected static string $resource = FobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
