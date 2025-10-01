<?php

namespace App\Filament\Resources\OperateurResource\RelationManagers;

use App\Models\ContactOperateur;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Forms\Form;
use Filament\Tables\Table;

class ContactOperateursRelationManager extends RelationManager
{
    protected static string $relationship = 'contacts';

    protected static ?string $title = 'Contacts';

    protected static ?string $recordTitleAttribute = 'nom';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nom_agent')->required(),
            Forms\Components\TextInput::make('postnom'),
            Forms\Components\TextInput::make('prenom'),
            Forms\Components\Radio::make('sexe')
                ->options([
                    'M' => 'Masculin',
                    'F' => 'Féminin',
                ])
                ->inline(),
            Forms\Components\TextInput::make('fonction'),
            Forms\Components\TextInput::make('telephone')->tel(),
            Forms\Components\TextInput::make('email')->email(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('nom_agent'),
            Tables\Columns\TextColumn::make('postnom'),
            Tables\Columns\TextColumn::make('prenom'),
            Tables\Columns\TextColumn::make('sexe'),
            Tables\Columns\TextColumn::make('fonction'),
            Tables\Columns\TextColumn::make('telephone'),
            Tables\Columns\TextColumn::make('email'),
        ]);
    }
}
