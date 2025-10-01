{{-- assets-du-client.blade.php --}}
<x-filament::page>
    <div class="flex justify-between text-xl">
        <div class="flex">
            <h1 class="font-bold text-gray-700">
                {{ $this->client->nom ?? 'Client inconnu' }}
            </h1>
            <span class="px-2"> > Assets</span>
        </div>
        <div class="flex justify-between">
            <x-filament::button
            class="mx-3"
                    tag="a"
                    color="gray"
                    href=""
                >
                Import
            </x-filament::button>
            <x-filament::button
                    tag="a"
                    color="primary"
                    href="{{ \App\Filament\Resources\AssetResource::getUrl('create', ['client_id' => $client->id]) }}"
                >
                New Asset
            </x-filament::button>
        </div>
    </div>
        {{ $this->table }}

</x-filament::page>
