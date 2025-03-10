<?php

namespace App\Filament\Resources\ReportBoatResource\Pages;

use App\Filament\Resources\ReportBoatResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewReportBoat extends ViewRecord
{
    protected static string $resource = ReportBoatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
