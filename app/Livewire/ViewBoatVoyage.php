<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ViewBoatVoyage extends Component
{    
    public $selectedVoyageId;
    
    public $infos_voyages = [];
    public $pobs = [];
    public $operations = [];
    public $champs = [];
    public $equipages = [];
    public $robs = [];
    public $liftings = [];
    public $rhcs = [];
    public $hses = [];
    public $daily_activities = [];
    public $voyageId=13;

    // Récupération de l'ID du voyage si passé en paramètre
    public function mount($voyageId = null)
    {
        $this->selectedVoyageId = $voyageId;

        if ($this->selectedVoyageId) {
            $this->loadVoyageData();
        }
    }

    public function loadVoyageData()
    {
        $this->infos_voyages = DB::table('voyages')
        ->join('boats', 'voyages.boat_id', '=', 'boats.id')
        ->join('champofboats as location', 'voyages.location', '=', 'location.id') // Alias pour location
        ->join('champofboats as destination', 'voyages.destination', '=', 'destination.id') // Alias pour destination
        ->join('categoryofboats', 'boats.categoryofboat_id', '=', 'categoryofboats.id')
        ->join('typeofboats', 'boats.typeofboat_id', '=', 'typeofboats.id') // Correction ici
        ->join('users', 'boats.user_id', '=', 'users.id')
        ->select(
            'voyages.*',
            'boats.nom as nom_bateau',
            'categoryofboats.nom as nom_categorie',
            'typeofboats.nom as nom_typedebateau',
            'location.nom as location_name', // Utilisation de l'alias
            'destination.nom as destination_name', // Utilisation de l'alias
            'users.name as user_name'
        )
        ->where('voyages.id', $this->selectedVoyageId)
        ->first();

        if ($this->infos_voyages) {
            $this->pobs = DB::table('pobs')->where('voyage_id', $this->selectedVoyageId)->get();
            
            $this->operations = DB::table('operations')
                ->join('champofboats', 'operations.champ', '=', 'champofboats.id')
                ->join('activityofboats', 'operations.activity', '=', 'activityofboats.id')
                ->select('operations.*', 'activityofboats.nom as activite_nom', 'champofboats.nom as champs_nom')
                ->where('operations.voyage_id', $this->selectedVoyageId)
                ->get();

            $this->champs = DB::table('champofboats')
                /*->join('champofboats', 'operations.champs', '=', 'champofboats.nom')
                ->select('champofboats.*')
                ->where('operations.voyage_id', $this->selectedVoyageId)
                ->distinct()*/
                ->get();

            $this->equipages = DB::table('equipages')->where('voyage_id', $this->selectedVoyageId)->get();
            $this->robs = DB::table('robs')->where('voyage_id', $this->selectedVoyageId)
            ->select('robs.*', 'robs.jourj-1 as jourj_1')->get();
            $this->liftings = DB::table('liftings')
                ->where('liftings.voyage_id', $this->selectedVoyageId)
                ->get();
            $this->hses = DB::table('hses')->where('voyage_id', $this->selectedVoyageId)->get();
            $this->rhcs = DB::table('rhcs')->where('voyage_id', $this->selectedVoyageId)->get();
            $this->daily_activities = DB::table('dailly_activities')->where('voyage_id', $this->selectedVoyageId)->get();
        }
    }

    public function render()
    {
        if (!$this->infos_voyages) {
            return view('livewire.view-boat-voyage', ['error' => 'Voyage non trouvé']);
        }

        return view('livewire.view-boat-voyage', [
            'infos_voyages' => $this->infos_voyages,
            'pobs' => $this->pobs,
            'operations' => $this->operations,
            'champs' => $this->champs,
            'crewings' => $this->equipages,
            'robs' => $this->robs,
            'hses' => $this->hses,
            'rhcs' => $this->rhcs,
            'liftings' => $this->liftings,
            'daily_activities' => $this->daily_activities,
        ]);
    }
}
