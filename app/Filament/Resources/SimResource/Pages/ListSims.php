<?php

namespace App\Filament\Resources\SimResource\Pages;

use App\Filament\Imports\ParcDeSimImporter;
use App\Filament\Resources\SimResource;
use App\Models\ParcDeSim;
use Filament\Actions;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

use Filament\Support\Facades\FilamentView;
use Filament\Tables\View\TablesRenderHook;
use Illuminate\Support\Facades\Blade;

class ListSims extends ListRecords
{
    protected static string $resource = SimResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImportAction::make()
                ->importer(ParcDeSimImporter::class)
                ->label('Import')
                ->icon('heroicon-o-arrow-up-on-square'),
            Actions\CreateAction::make(),
        ];
    }

    public function getTitle(): string
    {
        return 'Sims';
    }

    public function mount(): void
    {
        parent::mount();

        FilamentView::registerRenderHook(
            TablesRenderHook::TOOLBAR_END,
            fn (): string => Blade::render(<<<'BLADE'
                <div x-data="{ showHeaders: true }" class="ml-2">
                    <button 
                        @click="showHeaders = !showHeaders; document.querySelector('.fi-ta-header-actions')?.classList.toggle('hidden')" 
                        class="px-3 py-1 text-sm rounded bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600"
                    >
                        <span x-show="showHeaders">Masquer actions</span>
                        <span x-show="! showHeaders">Afficher actions</span>
                    </button>
                </div>
            BLADE),
            scopes: [static::class],
        );
    }

}
