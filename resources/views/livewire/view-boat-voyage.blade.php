<x-filament::page>
    <div class="dark:bg-gray-800 text-gray-900 dark:text-white rounded-lg shadow-md">
        <div class="mx-auto">
            <div class="flex flex-col py-2 mb-4 border-b px-6"> 
                <label for="" class="text-sm">{{ __('Date of the report') }} : {{ $infos_voyages->date ?? '' }}</label>
            </div>
            <div class="m-2 ">
                <div class="flex font-semibold bg-gray-100">
                    <span class="w-full text-sm px-6 py-2">{{ __('Infos boat') }}</span>
                </div>
                <div class="border px-4">
                    <table class="w-full table-auto px-6 text-xs">
                        <thead class="font-bold">
                            <td class="py-2">{{ __('Date') }}</td><td>{{ __('AssetID') }}</td><td>{{ __('AssetName') }}</td>
                            <td>{{ __('Category') }}</td><td>{{ __('Type') }}</td><td>{{ __('FIFI') }}</td>
                            <td>{{ __('AIS') }}</td><td>{{ __('Departure') }}</td><td>{{ __('Destination') }}</td>
                            <td>{{ __('Miles') }}</td><td>{{ __('Band landing') }}</td><td>{{ __('Passengers') }}</td>
                        </thead>
                        <tbody class="text-gray-700">
                            <tr>
                                <td class="py-2">{{ $infos_voyages->date ?? ''}}</td>
                                <td>{{ $infos_voyages->id ?? ''}}</td>
                                <td>{{ $infos_voyages->nom_bateau ?? '' }}</td>
                                <td>{{ $infos_voyages->nom_categorie ?? '' }}</td>
                                <td>{{ $infos_voyages->nom_typedebateau ?? '' }}</td>
                                <td>{{ $infos_voyages->fifi ?? ''}}</td>
                                <td>{{ $infos_voyages->ais ?? '' }}</td>
                                <td>{{ $infos_voyages->location_name ?? '' }}</td>
                                <td>{{ $infos_voyages->destination_name ?? '' }}</td>
                                <td>{{ $infos_voyages->miles ?? '' }}</td>
                                <td>{{ $infos_voyages->band_landing ?? '' }}</td>
                                <td>{{ $infos_voyages->passagers ?? '' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="m-2 my-4">
                <div class="flex font-semibold bg-gray-100 px-6">
                    <span class="w-full text-sm py-2">{{ __('POB') }}</span>
                </div>
                <div class="border px-4">
                    <table class="w-full table-auto px-6 text-xs">
                        <thead class="font-bold">
                            <td class="py-2">{{ __('Crew') }}</td><td>{{ __('cartering') }}</td>
                            <td>{{ __('Client') }}</td><td>{{ __('Visitor') }}</td>
                        </thead>
                        <tbody class="text-gray-700">
                            @foreach($pobs as $pob)
                                <tr>
                                    <td class="py-2">{{ $pob->crew ?? ''}}</td>
                                    <td>{{ $pob->cartering ?? ''}}</td>
                                    <td>{{ $pob->client ?? '' }}</td>
                                    <td>{{ $pob->visitor ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="m-2 my-4">
                <div class="flex font-semibold bg-gray-100 px-6">
                    <span class="w-full text-sm py-2">{{ __('Crewing') }}</span>
                </div>
                <div class="border px-4">
                    <table class="w-full table-auto px-6 text-xs">
                        <thead class="font-bold">
                            <td class="py-2">{{ __('Rank') }}</td><td>{{ __('Name') }}</td>
                            <td>{{ __('Last name') }}</td><td>{{ __('Details') }}</td>
                        </thead>
                        <tbody class="text-gray-700">
                            @foreach($equipages as $equipage)
                                <tr>
                                    <td class="py-2">{{ $equipage->rank ?? ''}}</td>
                                    <td>{{ $equipage->nom ?? '' }}</td>
                                    <td>{{ $equipage->postnom ?? ''}}</td>
                                    <td>{{ $equipage->detail ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="m-2 my-4">
                <div class="flex font-semibold bg-gray-100 px-6">
                    <span class="w-full text-sm py-2">{{ __('Operations') }}</span>
                </div>
                <div class="border px-4">
                    <table class="w-full table-auto px-6 text-xs">
                        <thead class="font-bold">
                            <td class="py-2">{{ __('From') }}</td><td>{{ __('To') }}</td><td>{{ __('Duration') }}</td>
                            <td>{{ __('Activity') }}</td><td>{{ __('Champ') }}</td><td>{{ __('Details') }}</td>
                        </thead>
                        <tbody class="text-gray-700">
                            @foreach($operations as $operation)
                                <tr>
                                    <td class="py-2">{{ $operation->from ?? ''}}</td>
                                    <td>{{ $operation->to ?? ''}}</td>
                                    <td>{{ $operation->time ?? '' }}</td>
                                    <td>{{ $operation->activite_nom ?? '' }}</td>
                                    <td>{{ $operation->champs_nom ?? '' }}</td>
                                    <td>{{ $operation->detail ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="m-2 my-4">
                <div class="flex font-semibold bg-gray-100 px-6">
                    <span class="w-full text-sm py-2">{{ __('ROB') }}</span>
                </div>
                <div class="border px-4">
                    <table class="w-full table-auto px-6 text-xs">
                        <thead class="font-bold">
                            <td class="py-2">{{ __('Product') }}</td><td>{{ __('Jourj-1') }}</td><td>{{ __('Received') }}</td>
                            <td>{{ __('Delivered') }}</td><td>{{ __('Producted') }}</td><td>{{ __('Consumption') }}</td>
                            <td>{{ __('Correction') }}</td><td>{{ __('Jourj') }}</td>
                        </thead>
                        <tbody class="text-gray-700">
                            @foreach($robs as $rob)
                                <tr>
                                    <td class="py-2">{{ $rob->product ?? ''}}</td>
                                    <td>{{ $rob->jourj_1 ?? '' }}</td>
                                    <td>{{ $rob->received ?? ''}}</td>
                                    <td>{{ $rob->delivered ?? '' }}</td>
                                    <td>{{ $rob->produced ?? '' }}</td>
                                    <td>{{ $rob->consumption ?? '' }}</td>
                                    <td>{{ $rob->correction ?? '' }}</td>
                                    <td>{{ $rob->jourj ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="m-2 my-4">
                <div class="flex font-semibold bg-gray-100 px-6">
                    <span class="w-full text-sm py-2">{{ __('Liftings') }}</span>
                </div>
                <div class="border px-4">
                    <table class="w-full table-auto px-6 text-xs">
                        <thead class="font-bold">
                            <td class="py-2">{{ __('Quantity') }}</td><td>{{ __('Weigth') }}</td><td>{{ __('Champ') }}</td>
                            <td>{{ __('Operation') }}</td><td>{{ __('Details') }}</td>
                        </thead>
                        <tbody class="text-gray-700">
                            @foreach($liftings as $lifting)
                                <tr>
                                    <td class="py-2">{{ $lifting->quantite ?? ''}}</td>
                                    <td>{{ $lifting->weight ?? '' }}</td>
                                    <td>{{ $lifting->champ ?? ''}}</td>
                                    <td>{{ $lifting->operation ?? '' }}</td>
                                    <td>{{ $lifting->details ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="m-2 my-4">
                <div class="flex font-semibold bg-gray-100 px-6">
                    <span class="w-full text-sm py-2">{{ __('Hses') }}</span>
                </div>
                <div class="border px-4">
                    <table class="w-full table-auto px-6 text-xs">
                        <thead class="font-bold">
                            <td class="py-2">{{ __('Injury') }}</td><td>{{ __('Sea_state') }}</td><td>{{ __('Pollution') }}</td>
                            <td>{{ __('Damage') }}</td><td>{{ __('Near miss') }}</td><td>{{ __('Illness') }}</td>
                            <td>{{ __('Permit to work') }}</td><td>{{ __('Drill') }}</td><td>{{ __('Safety meeting') }}</td>
                        </thead>
                        <tbody class="text-gray-700">
                            @foreach($hses as $hse)
                                <tr>
                                    <td class="py-2">{{ $hse->injury ?? ''}}</td>
                                    <td>{{ $hse->sea_state ?? ''}}</td>
                                    <td>{{ $hse->pollution ?? '' }}</td>
                                    <td>{{ $hse->damage ?? '' }}</td>
                                    <td>{{ $hse->near_miss ?? '' }}</td>
                                    <td>{{ $hse->illness ?? ''}}</td>
                                    <td>{{ $hse->permit_to_work ?? '' }}</td>
                                    <td>{{ $hse->drill ?? '' }}</td>
                                    <td>{{ $hse->safety_meeting ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="m-2 my-4">
                <div class="flex font-semibold bg-gray-100 px-6">
                    <span class="w-full text-sm py-2">{{ __('Rhcs') }}</span>
                </div>
                <div class="border px-4">
                    <table class="w-full table-auto px-6 text-xs">
                        <thead class="font-bold">
                            <td class="py-2">{{ __('Machinery') }}</td><td>{{ __('Disponibility') }}</td><td>{{ __('Jourj_1') }}</td>
                            <td>{{ __('Jourj') }}</td><td>{{ __('RH') }}</td><td>{{ __('Stby') }}</td><td>{{ __('Am') }}</td><td>{{ __('Pm') }}</td>
                        </thead>
                        <tbody class="text-gray-700">
                            @foreach($rhcs as $rhc)
                                <tr>
                                    <td class="py-2">{{ $rhc->machinery ?? ''}}</td>
                                    <td>{{ $rhc->disponibility ?? ''}}</td>
                                    <td>{{ $rhc->jourj_1 ?? '' }}</td>
                                    <td>{{ $rhc->jourj ?? '' }}</td>
                                    <td>{{ $rhc->rh ?? '' }}</td>
                                    <td>{{ $rhc->stby ?? ''}}</td>
                                    <td>{{ $rhc->am ?? '' }}</td>
                                    <td>{{ $rhc->pm ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <style>
            .edit-bouton:hover{
                color:blue;
            }
            .delete-bouton:hover{
                color:red;
            }
            tbody tr:hover{
                background-color: rgb(245 245 244 );
            }
        </style>
    </div>
</x-filament::page>



