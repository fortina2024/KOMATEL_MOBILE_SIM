<?php

namespace App\Filament\Resources\ClientResource\Pages;

use App\Filament\Resources\ClientResource;
use Filament\Resources\Pages\Page;
use App\Models\Client;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Illuminate\Database\Eloquent\Builder;

class AssetsDuClient extends Page implements HasTable
{
    use InteractsWithTable;
    
    protected static string $resource = ClientResource::class;

    //protected static string $view = 'filament.resources.client-resource.pages.assets-du-client';

    protected static string $view = 'filament.pages.assets-du-client';

    public ?Client $client = null;

    public function mount($record): void
    {
        $this->client = Client::findOrFail($record);

    }

    protected function getTableQuery(): Builder
    {
        return $this->client->assets()->getQuery();
    }

    public function getTitle(): string
    {
        return '';
    }

    
    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('marque')
                ->searchable(),
            Tables\Columns\TextColumn::make('model')
                ->searchable(),
            Tables\Columns\TextColumn::make('immatriculation')
                ->searchable(),
            Tables\Columns\TextColumn::make('numero_flotte')
                ->searchable(),
            Tables\Columns\TextColumn::make('type_asset.description')
                ->sortable()
                ->searchable(),
            Tables\Columns\TextColumn::make('annee_fab')
                ->sortable()
                ->searchable(),
            Tables\Columns\IconColumn::make('actif')
                ->boolean(),
            Tables\Columns\TextColumn::make('device.nom')
                ->sortable()
                ->searchable(),
            Tables\Columns\TextColumn::make('site_client.nom')
                ->label('Site')
                ->searchable(),
            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            Tables\Columns\TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            ];
    }

    protected function getViewData(): array
    {
        return [
            'client' => $this->client,
        ];
    }

    
}
