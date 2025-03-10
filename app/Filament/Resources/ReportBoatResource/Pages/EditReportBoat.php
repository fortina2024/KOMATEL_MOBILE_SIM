<?php

namespace App\Filament\Resources\ReportBoatResource\Pages;

use App\Filament\Resources\ReportBoatResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReportBoat extends EditRecord
{
    protected static string $resource = ReportBoatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
