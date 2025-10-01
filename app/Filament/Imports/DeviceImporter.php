<?php

namespace App\Filament\Imports;

use App\Models\Device;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class DeviceImporter extends Importer
{
    protected static ?string $model = Device::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('nom')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('fournisseur')
                ->rules(['max:255']),
            ImportColumn::make('imei')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('numero_serie')
                ->rules(['max:255']),
            ImportColumn::make('active')
                ->requiredMapping()
                ->boolean()
                ->rules(['required', 'boolean']),
            ImportColumn::make('type_device_id')
                ->numeric()
                ->rules(['integer']),
            ImportColumn::make('parc_de_sim_id')
                ->numeric()
                ->rules(['integer']),
            ImportColumn::make('date_mise_en_service_device')
                ->rules(['date']),
        ];
    }

    public function resolveRecord(): ?Device
    {
        $record = new Device();
    
        $allowed = collect(self::getColumns())->map(fn ($col) => $col->getName())->toArray();
    
        foreach ($this->data as $field => $value) {
            if (! in_array($field, $allowed)) {
                continue;
            }
    
            // Cas du champ actif
            if ($field === 'active') {
                $value = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? 0;
            }
    
            // Cas de la date de mise en service
            if ($field === 'date_mise_en_service_device' && !empty($value)) {
                try {
                    // Essayer le format jour/mois/année
                    $value = \Carbon\Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
                } catch (\Throwable $e) {
                    try {
                        $value = \Carbon\Carbon::parse($value)->format('Y-m-d');
                    } catch (\Throwable $e2) {
                        $value = null; // si vraiment illisible → on met null
                    }
                }
            }
    
            $record->$field = $value;
        }
    
        return $record;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your device import has completed and ' . number_format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
