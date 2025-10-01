<x-filament::page>
    <div>
        {{-- Onglets --}}
        <div style="margin-top: -20px;">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <button
                    wire:click="$set('activeTab', 'type_assets')"
                    class="whitespace-nowrap border-b-2 p-4 text-sm font-medium {{ $activeTab === 'type_assets' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}"
                >
                    Types d'Assets
                </button>

                <button
                    wire:click="$set('activeTab', 'type_devices')"
                    class="whitespace-nowrap border-b-2 p-4 text-sm font-medium {{ $activeTab === 'type_devices' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}"
                >
                    Types de Devices
                </button>

                <button
                    wire:click="$set('activeTab', 'profil_sims')"
                    class="whitespace-nowrap border-b-2 p-4 text-sm font-medium {{ $activeTab === 'profil_sims' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}"
                >
                    Profils SIM
                </button>

                <button
                    wire:click="$set('activeTab', 'bundles')"
                    class="whitespace-nowrap border-b-2 p-4 text-sm font-medium {{ $activeTab === 'bundles' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}"
                >
                    Bundles
                </button>
            </nav>
        </div>

        {{-- Table Filament --}}
        <div>
            {{ $this->table }}
        </div>
    </div>
</x-filament::page>
