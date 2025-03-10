<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReportBoatResource\Pages;
use App\Filament\Resources\ReportBoatResource\RelationManagers;
use App\Models\ReportBoat;
use App\Models\Voyage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReportBoatResource extends Resource
{
    protected static ?string $model = Voyage::class; //ReportBoat

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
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
            'index' => Pages\ListReportBoats::route('/'),
            'create' => Pages\CreateReportBoat::route('/create'),
            'view' => Pages\ViewReportBoat::route('/{record}'),
            'edit' => Pages\EditReportBoat::route('/{record}/edit'),
        ];
    }
}
