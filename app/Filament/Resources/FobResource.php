<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FobResource\Pages;
use App\Filament\Resources\FobResource\RelationManagers;
use App\Models\Fob;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FobResource extends Resource
{
    protected static ?string $model = Fob::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Assets FOB';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('date')
                    ->required(),
                Forms\Components\TextInput::make('campboss_id')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('hotel_id')
                    ->tel()
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('chambre_id')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('nom_client')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('postnom_client')
                    ->maxLength(255),
                Forms\Components\TextInput::make('prenom_client')
                    ->maxLength(255),
                Forms\Components\TextInput::make('genre')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('petit_dej')
                    ->numeric(),
                Forms\Components\TextInput::make('dejeuner')
                    ->numeric(),
                Forms\Components\TextInput::make('diner')
                    ->numeric(),
                Forms\Components\TextInput::make('companie_id')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('costcenter_id')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('type_de_cout')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('campboss_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('hotel_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('chambre_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nom_client')
                    ->searchable(),
                Tables\Columns\TextColumn::make('postnom_client')
                    ->searchable(),
                Tables\Columns\TextColumn::make('prenom_client')
                    ->searchable(),
                Tables\Columns\TextColumn::make('genre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('petit_dej')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('dejeuner')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('diner')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('companie_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('costcenter_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type_de_cout')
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
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListFobs::route('/'),
            'create' => Pages\CreateFob::route('/create'),
            'view' => Pages\ViewFob::route('/{record}'),
            'edit' => Pages\EditFob::route('/{record}/edit'),
        ];
    }
}
