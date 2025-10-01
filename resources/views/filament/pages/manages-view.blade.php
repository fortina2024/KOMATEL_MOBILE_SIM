<x-filament-panels::page>
    <div x-data="{ tab: 'typeAssets' }" class="space-y-6">

        {{-- Onglets --}}
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <button
                    @click="tab = 'typeAssets'"
                    :class="tab === 'typeAssets' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap border-b-2 px-1 py-4 text-sm font-medium"
                >
                    Types d'Assets
                </button>

                <button
                    @click="tab = 'typeDevices'"
                    :class="tab === 'typeDevices' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap border-b-2 px-1 py-4 text-sm font-medium"
                >
                    Types de Devices
                </button>
            </nav>
        </div>

        {{-- Contenu de l'onglet TypeAssets --}}
        <div x-show="tab === 'typeAssets'" x-cloak>
            {{ $this->getTypeAssetsTable() }}
        </div>

        {{-- Contenu de l'onglet TypeDevices --}}
        <div x-show="tab === 'typeDevices'" x-cloak>
            {{ $this->getTypeDevicesTable() }}
        </div>

    </div>
</x-filament-panels::page>
