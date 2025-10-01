<?php

namespace App\Filament\Resources;

use Filament\Resources\Resource;

use App\Filament\Resources\ClientResource\Pages;
use App\Filament\Resources\ClientResource\RelationManagers;
use App\Models\AssetClient;
use App\Models\Client;
use CommerceGuys\Addressing\Country\CountryRepository;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Wizard;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Log;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static ?string $navigationIcon = 'heroicon-s-user-group';

    protected static ?string $navigationGroup = 'Gestion des clients';

    protected static ?int $navigationSort = 1;

    protected static array $contactData = [];
    
    protected static array $siteData = [];


    public static function form(Form $form): Form
    {
        $countries = (new CountryRepository())->getList();
        
        return $form
        ->schema([
            Wizard::make()
                ->columnSpanFull()
                ->schema([
                    Wizard\Step::make('Coordonnées')
                        ->icon('heroicon-s-user')
                        ->schema([
                            Grid::make(3)
                                ->schema([
                                    Forms\Components\TextInput::make('nom')
                                        ->required()
                                        ->maxLength(255),
                                    Forms\Components\Select::make('pays')
                                        ->label('Pays')
                                        ->required()
                                        ->options($countries)
                                        ->preload()
                                        ->searchable(),
                                    Forms\Components\TextInput::make('identifiant')
                                        ->required()
                                        ->maxLength(50),
                                ])
                        ]),
        
                Wizard\Step::make('Contacts')
                    ->icon('heroicon-s-phone')
                    ->schema([
                        Repeater::make('contacts')
                            ->schema([
                                Forms\Components\TextInput::make('nom_contact'),
                                Forms\Components\TextInput::make('prenom_contact'),
                                Forms\Components\TextInput::make('telephone')
                                    ->label('Téléphone'),
                                Forms\Components\TextInput::make('mail')
                                    ->email()
                                    ->label('Email'),
                            ])
                            ->columns(4)
                            ->collapsed()
                    ])->hiddenOn([
                        \Filament\Resources\Pages\ViewRecord::class,
                        \Filament\Resources\Pages\EditRecord::class,
                    ]),
                
                Wizard\Step::make('Sites')
                    ->icon('heroicon-s-globe-alt')
                    ->schema([
                        Repeater::make('sites')
                            ->schema([
                                Forms\Components\TextInput::make('nom')
                                    ->required(),
                                Forms\Components\Select::make('pays')
                                    ->label('Pays')
                                    ->required()
                                    ->options($countries)
                                    ->preload()
                                    ->searchable(),
                            ]) ->columns(3)->collapsed()
                    ])->hiddenOn([
                        \Filament\Resources\Pages\ViewRecord::class,
                        \Filament\Resources\Pages\EditRecord::class,
                    ]),
            ])
        ]);
        
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom')
                    ->searchable(),
                Tables\Columns\TextColumn::make('pays')
                    ->searchable(),
                Tables\Columns\TextColumn::make('identifiant')
                    ->searchable(),
                Tables\Columns\TextColumn::make('assets_count')
                    ->label('Assets')
                    ->counts('assets')
                    ->sortable(),
                Tables\Columns\TextColumn::make('devices_count')
                    ->label('Devices')
                    ->sortable(),
                Tables\Columns\TextColumn::make('sims_count')
                    ->label('SIMs')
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
                    Action::make('Voir assets')
                        ->url(fn (Client $record) => ClientResource::getUrl('assets', ['record' => $record->id]))
                        ->label('Assets')
                        ->icon('heroicon-s-truck'),
                    Action::make('service')
                        ->label('Services')
                        ->url(fn ($record) => \App\Filament\Resources\ServiceResource::getUrl('index', ['client' => $record->id]))
                        ->icon('heroicon-s-wrench')
                        ->color('primary'),
                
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
            \App\Filament\Resources\ClientResource\RelationManagers\ContactsRelationManager::class,
            \App\Filament\Resources\ClientResource\RelationManagers\SitesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClients::route('/'),
            'create' => Pages\CreateClient::route('/create'),
            'view' => Pages\ViewClient::route('/{record}'),
            'edit' => Pages\EditClient::route('/{record}/edit'),
            'assets' => Pages\AssetsDuClient::route('/{record}/assets'),
        ];
    }


    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->select('clients.*')
            ->selectSub(function ($query) {
                // COUNT devices via assets.device_id
                $query->from('assets')
                    ->join('devices', 'devices.id', '=', 'assets.device_id')
                    ->selectRaw('COUNT(DISTINCT devices.id)')
                    ->whereColumn('clients.id', 'assets.client_id');
            }, 'devices_count')
            ->selectSub(function ($query) {
                // COUNT sims via devices.sim_id
                $query->from('assets')
                    ->join('devices', 'devices.id', '=', 'assets.device_id')
                    ->join('parc_de_sims', 'parc_de_sims.id', '=', 'devices.parc_de_sim_id')
                    ->selectRaw('COUNT(DISTINCT parc_de_sims.id)')
                    ->whereColumn('clients.id', 'assets.client_id');
            }, 'sims_count');
    }
    

}
