<?php

namespace App\Filament\Imports;

use App\Models\ParcDeSim;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class ParcDeSimImporter extends Importer
{
    protected static ?string $model = ParcDeSim::class;

    protected array $skippedRows = [];

    public static function getCsvDelimiter(): string
    {
        return ';'; // 🔥 force le séparateur en point-virgule
    }

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('iccid')
                ->rules(['max:255']),
            ImportColumn::make('msisdn')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('imsi')
                ->rules(['max:255']),
            ImportColumn::make('active'),
            ImportColumn::make('date_activation')
                ->requiredMapping()
                ->rules(['date']),
            ImportColumn::make('date_mise_en_service')
                ->requiredMapping()
                ->rules(['date']),
            ImportColumn::make('profil_sim_id')
                ->requiredMapping()
                ->rules(['integer']),
            ImportColumn::make('operateur_id')
                ->requiredMapping()
                ->rules(['integer']),
            ImportColumn::make('bundle_id')
                ->requiredMapping()
                ->rules(['integer']),
        ];
    }

   /* public function resolveRecord(): ?ParcDeSim
    {
        // return ParcDeSim::firstOrNew([
        //     // Update existing records, matching them by `$this->data['column_name']`
        //     'email' => $this->data['email'],
        // ]);

        return new ParcDeSim();
    }*/

    /*public function resolveRecord(): ?ParcDeSim
    {
        $record = new ParcDeSim();
        //dd($this->data); 
        $allowed = collect(self::getColumns())->map(fn ($col) => $col->getName())->toArray();

        foreach ($this->data as $field => $value) {
            if (! in_array($field, $allowed)) {
                continue;
            }
    
            if ($field === 'active') {
                $value = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? 0;
            }
    
            if (in_array($field, ['date_activation', 'date_mise_en_service']) && !empty($value)) {
                try {
                    // Essayer plusieurs formats courants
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
    }*/

    public function resolveRecord(): ?ParcDeSim
    {
        // 🔎 Vérifier l'existence d'un enregistrement avec l’un des 3 champs
        $existing = ParcDeSim::query()
            ->where('msisdn', $this->data['msisdn'] ?? null)
            ->orWhere('iccid', $this->data['iccid'] ?? null)
            ->orWhere('imsi', $this->data['imsi'] ?? null)
            ->first();

        // ❌ Si un doublon est trouvé, on ignore cette ligne
        if ($existing) {
            $this->skippedRows[] = $this->data;
            return null;
        }

        $record = new ParcDeSim();

        $allowed = collect(self::getColumns())->map(fn ($col) => $col->getName())->toArray();

        foreach ($this->data as $field => $value) {
            if (! in_array($field, $allowed)) {
                continue;
            }

            if ($field === 'active') {
                $value = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? 0;
            }

            if (in_array($field, ['date_activation', 'date_mise_en_service']) && !empty($value)) {
                try {
                    $value = \Carbon\Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
                } catch (\Throwable $e) {
                    try {
                        $value = \Carbon\Carbon::parse($value)->format('Y-m-d');
                    } catch (\Throwable $e2) {
                        $value = null;
                    }
                }
            }

            $record->$field = $value;
        }

        return $record;
    }



    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your parc de sim import has completed and ' . number_format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

            // 🔥 Récupérer les lignes ignorées (doublons)
        if (method_exists($import->getImporter(), 'getSkippedRows')) {
            $skipped = $import->getImporter()->getSkippedRows();
            if (!empty($skipped)) {
                $body .= ' ' . count($skipped) . ' doublon(s) ignoré(s).';
            }
        }

        return $body;
    }

    public function getSkippedRows(): array
    {
        return $this->skippedRows;
    }


}
