<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Filament\Resources\ServiceResource\RelationManagers;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('client_id')
                    ->relationship('client', 'nom')
                    ->reactive()
                    ->default(request()->get('client_id'))
                    ->afterStateUpdated(fn ($set) => $set('site_client_id', null)),          
                Forms\Components\Select::make('site_client_id')
                    ->relationship('site_client', 'nom')
                    ->reactive()
                    ->options(function (callable $get) {
                        $clientId = $get('client_id');
                
                        if (!$clientId) return [];
                
                        return \App\Models\SiteClient::where('client_id', $clientId)
                            ->get()
                            ->mapWithKeys(function ($site) {
                                return [$site->id => $site->nom . ' (' . $site->pays . ')'];
                            })
                            ->toArray();
                    })
                    ->preload()
                    ->searchable()
                    ->afterStateUpdated(fn ($set) => $set('asset_id', null)),              
                Forms\Components\Select::make('asset_id')
                    ->label('Asset (Immatriculation)')
                    ->relationship('asset', 'marque')
                    ->reactive()
                    ->options(function (callable $get) {
                        $siteId = $get('site_client_id');
                
                        if (!$siteId) {
                            return [];
                        }
                
                        return \App\Models\Asset::where('site_client_id', $siteId)
                            ->get()
                            ->mapWithKeys(function ($asset) {
                                return [$asset->id => $asset->marque . ' (' . $asset->immatriculation . ')'];
                            })
                            ->toArray();
                    })
                    ->preload()
                    ->searchable()
                    ->disabled(fn (callable $get) => empty($get('site_client_id')))
                    ->required(),                 
                Forms\Components\Select::make('device_id')
                    ->label('Device')
                    ->required()
                    ->options(function () {
                        return \App\Models\Device::all()
                            ->mapWithKeys(fn ($device) => [
                                $device->id => $device->nom . ' (' . $device->imei . ')',
                            ])
                            ->toArray();
                    })
                    ->searchable()
                    ->preload(),                
                Forms\Components\DateTimePicker::make('date_installation')
                    ->label('Date d\'installation'),
                Forms\Components\DateTimePicker::make('date_mise_en_service')
                    ->label('Date de mise en service'),
                Forms\Components\DateTimePicker::make('date_desinstallation')
                    ->label('Date de désinstallation'),
                Forms\Components\Select::make('user_id')
                    ->label('Intervenant')
                    ->relationship('user','name')
                    ->default(null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client.nom')
                    ->label('Client')
                    ->sortable(),
                Tables\Columns\TextColumn::make('site_client.nom')
                    ->label('Site')
                    ->sortable(),
                Tables\Columns\TextColumn::make('asset.immatriculation')
                    ->label('Asset')
                    ->sortable(),                 
                Tables\Columns\TextColumn::make('device.nom')
                    ->label('device')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_installation')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_mise_en_service')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_desinstallation')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Intervenant')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'view' => Pages\ViewService::route('/{record}'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
    
}
