<?php

namespace App\Filament\Pages;

use App\Models\Bundle;
use App\Models\ProfilSim;
use App\Models\TypeAsset;
use App\Models\TypeDevice;
use Filament\Forms;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\CreateAction;

class Manage extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-cog';
    protected static string $view = 'filament.pages.manage';
    protected static ?string $slug = 'manage';
    public string $activeTab = 'type_assets';

    protected function getTableQuery()
    {
        return match ($this->activeTab) {
            'type_assets' => TypeAsset::query(),
            'type_devices' => TypeDevice::query(),
            'profil_sims' => ProfilSim::query(),
            'bundles' => Bundle::query(),
            default => TypeAsset::query(),
        };
    }

    protected function getTableColumns(): array
    {
        if (in_array($this->activeTab, ['type_assets', 'type_devices'])) {
            return [
                Tables\Columns\TextColumn::make('id')->label('ID'),
                Tables\Columns\TextColumn::make('description')->label('Description'),
            ];
        }
    
        if ($this->activeTab === 'profil_sims') {
            return [
                Tables\Columns\TextColumn::make('id'),
                Tables\Columns\TextColumn::make('type'),
            ];
        }
    
        if ($this->activeTab === 'bundles') {
            return [
                Tables\Columns\TextColumn::make('id'),
                Tables\Columns\TextColumn::make('nom'),
            ];
        }
    
        return [];
    }
    
    protected function getTableActions(): array
    {
        return [
            \Filament\Tables\Actions\ActionGroup::make([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ]),
        ];
    }
    
    
    protected function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->columns($this->getTableColumns())
            ->actions([
                EditAction::make()
                    ->form(function () {
                        return match ($this->activeTab) {
                            'type_assets', 'type_devices' => [
                                Forms\Components\TextInput::make('description')
                                    ->required()
                                    ->maxLength(255),
                            ],
                            'profil_sims' => [
                                Forms\Components\TextInput::make('type')
                                    ->required()
                                    ->maxLength(255),
                            ],
                            'bundles' => [
                                Forms\Components\TextInput::make('nom')
                                    ->required()
                                    ->maxLength(255),
                            ],
                            default => [],
                        };
                    }),
                DeleteAction::make(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->form(function () {
                        return match ($this->activeTab) {
                            'type_assets', 'type_devices' => [
                                Forms\Components\TextInput::make('description')
                                    ->required()
                                    ->maxLength(255),
                            ],
                            'profil_sims' => [
                                Forms\Components\TextInput::make('type')
                                    ->required()
                                    ->maxLength(255),
                            ],
                            'bundles' => [
                                Forms\Components\TextInput::make('nom')
                                    ->required()
                                    ->maxLength(255),
                            ],
                            default => [],
                        };
                    })
                    ->action(function (array $data) {
                        $modelClass = match ($this->activeTab) {
                            'type_assets' => TypeAsset::class,
                            'type_devices' => TypeDevice::class,
                            'profil_sims' => ProfilSim::class,
                            'bundles' => Bundle::class,
                            default => null,
                        };

                        if ($modelClass) {
                            $modelClass::create($data);
                        }
                    })
                    ->modalHeading('Ajouter un élément')
                    ->modalButton('Créer'),
            ]);
    }
        
    public function updatedActiveTab(): void
    {
        $this->resetPage();
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('description')
                ->required()
                ->maxLength(255),
        ];
    }

}
