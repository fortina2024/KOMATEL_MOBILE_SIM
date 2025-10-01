<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FournisseurDeviceResource\Pages;
use App\Filament\Resources\FournisseurDeviceResource\RelationManagers;
use App\Models\FournisseurDevice;
use CommerceGuys\Addressing\Country\CountryRepository;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FournisseurDeviceResource extends Resource
{
    protected static ?string $model = FournisseurDevice::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Fournisseurs';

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
                                ->maxLength(255),
                        ])->columns(2),  
                    Wizard\Step::make('Contacts')
                        ->icon('heroicon-s-phone')
                        ->schema([
                            Repeater::make('contacts')
                            ->schema([
                            Forms\Components\TextInput::make('nom_agent')
                                ->label('Nom')
                                ->required()
                                ->maxLength(255),
                    
                            Forms\Components\TextInput::make('postnom')
                                ->label('Post-nom')
                                ->maxLength(255),
                    
                            Forms\Components\TextInput::make('prenom')
                                ->label('Prénom')
                                ->maxLength(255),
                    
                            Forms\Components\Radio::make('sexe')
                                ->label('Sexe')
                                ->required()
                                ->options([
                                    'M' => 'Masculin',
                                    'F' => 'Féminin',
                                ]),
                    
                            Forms\Components\TextInput::make('fonction')
                                ->label('Fonction')
                                ->maxLength(255),
                    
                            Forms\Components\TextInput::make('telephone')
                                ->label('Téléphone')
                                ->tel()
                                ->required()
                                ->maxLength(20),
                    
                            Forms\Components\TextInput::make('email')
                                ->label('Adresse e-mail')
                                ->email()
                                ->required()
                                ->maxLength(255),
                        ])->columns(4)
                    ]),
                ]),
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
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListFournisseurDevices::route('/'),
            'create' => Pages\CreateFournisseurDevice::route('/create'),
            'edit' => Pages\EditFournisseurDevice::route('/{record}/edit'),
        ];
    }
}
