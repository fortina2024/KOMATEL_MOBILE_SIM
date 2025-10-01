<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SaveBoatReportService
{
    public static function store()
    {
        // Récupérer toutes les données stockées dans la session
        $session_volHelico = Session::get('volHelico_form_data', []);
        $session_equipageHelico = Session::get('equipageHelico_form_data', []);
        $session_fuelHelico = Session::get('fuelHelico_form_data', []);
        $session_passagerHelico = Session::get('passagerHelico_form_data', []);
        $session_cargoHelico = Session::get('cargoHelico_form_data', []);
        $session_transitHelico = Session::get('transitHelico_form_data', []);

        DB::beginTransaction();
        try {


            DB::commit();
            
            // Nettoyer la session après l'enregistrement
            Session::forget(['volHelico_form_data', 'equipageHelico_form_data', 'fuelHelico_form_data',
            'passagerHelico_form_data', 'cargoHelico_form_data', 'transitHelico_form_data']);

            return redirect()->route('filament.admin.resources.vol-helicos.index')
                ->with('success', 'Enregistrement effectué avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            return back()->withErrors(['error' => 'Une erreur est survenue, la transaction a été annulée.']);
        }
    }
}
