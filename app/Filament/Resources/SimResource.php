<?php

namespace App\Filament\Resources;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use App\Filament\Resources\SimResource\Pages;
use App\Models\ParcDeSim;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Tables\Actions\ImportAction;
use App\Filament\Imports\ParcDeSimImporter;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\Storage;


class SimResource extends Resource
{
    protected static ?string $model = ParcDeSim::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Section::make('Sims opérationnelles')
                ->description('Prise en charge des sims, entrez toutes les informations nécessaires.')
                ->schema([
                    Grid::make(3)
            ->schema([
                Forms\Components\TextInput::make('msisdn')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('iccid')
                    ->maxLength(255)
                    ->required()
                    ->default(null),
                Forms\Components\TextInput::make('imsi')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\Toggle::make('active')
                    ->required(),
                Forms\Components\Select::make('profil_sim_id')
                    ->label('Profil')
                    ->relationship('profil_sim', 'type')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('operateur_id')
                    ->label('Opérateur')
                    ->relationship('operateur', 'nom')
                    ->searchable()
                    ->required()
                    ->preload()
                    ->default(null),
                Forms\Components\Select::make('bundle_id')
                    ->label('Bundle')
                    ->relationship('bundle', 'nom')
                    ->searchable()
                    ->preload()
                    ->default(null),
                Forms\Components\DatePicker::make('date_activation'),
                Forms\Components\DatePicker::make('date_mise_en_service'),
                ])                   
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('msisdn')
                    ->searchable(),
                Tables\Columns\TextColumn::make('iccid')
                    ->searchable(),
                Tables\Columns\TextColumn::make('imsi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('bundle.nom')
                    ->searchable(),
                Tables\Columns\TextColumn::make('profil_sim.type')
                    ->label('Profil')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('operateur.nom')
                    ->label('Operateur')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\IconColumn::make('active')
                    ->boolean()
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('date_activation')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_mise_en_service')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                /*SelectFilter::make('profil_sim.type')
                    ->label('Client'),
                SelectFilter::make('operateur.nom')
                    ->label('Operateur'),
                SelectFilter::make('active')
                    ->label('Active'),*/
            ])
            /*->headerActions([ 
                \Filament\Tables\Actions\ActionGroup::make([
                    ImportAction::make()
                        ->importer(ParcDeSimImporter::class)
                        ->label('Importer SIMs')
                        ->icon('heroicon-o-arrow-up-on-square'),
                    //\Filament\Tables\Actions\CreateAction::make(),
                    // autres actions
                ])
            ])*/
            ->actions([
                \Filament\Tables\Actions\ActionGroup::make([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                 ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    FilamentExportBulkAction::make('export'),
                    //Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]) ->striped();
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSims::route('/'),
            'create' => Pages\CreateSim::route('/create'),
            'view' => Pages\ViewSim::route('/{record}'),
            'edit' => Pages\EditSim::route('/{record}/edit'),
        ];
    }

    private static function getCsvHeaders($file): array
    {
        if (! $file) {
            return [];
        }
    
        // Si c'est un UploadedFile
        if ($file instanceof \Illuminate\Http\UploadedFile) {
            $path = $file->getRealPath();
        }
        // Si c'est une string (chemin livewire-tmp)
        elseif (is_string($file) && \Storage::disk('local')->exists($file)) {
            $path = \Storage::disk('local')->path($file);
        }
        // Si c'est un array (cas FileUpload avec livewire-tmp)
        elseif (is_array($file) && isset($file['path'])) {
            $path = \Storage::disk('local')->path($file['path']);
        } else {
            return [];
        }
    
        try {
            // Lire les entêtes de la première ligne
            $import = new \Maatwebsite\Excel\HeadingRowImport(1);
            $headers = $import->toArray($path)[0][0] ?? [];
        } catch (\Throwable $e) {
            return [];
        }
    
        return collect($headers)->mapWithKeys(fn($col) => [$col => $col])->toArray();
    }
    


}
