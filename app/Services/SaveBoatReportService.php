<?php

namespace App\Services;

use App\Models\DaillyActivity;
use App\Models\Equipage;
use App\Models\Hse;
use App\Models\Lifting;
use App\Models\Operation;
use App\Models\Voyage;
use App\Models\Pob;
use App\Models\Rhc;
use App\Models\Rob;
use App\Models\WeatherConditions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SaveBoatReportService
{
    public static function store()
    {
        // Récupérer toutes les données stockées dans la session
        $session_voyage = Session::get('voyage_form_data', []);
        $session_pob = Session::get('pob_form_data', []);
        $session_equipage = Session::get('equipage_form_data', []);
        $session_operation = Session::get('operation_form_data', []);
        $session_lifting = Session::get('lifting_form_data', []);
        $session_rob = Session::get('rob_form_data', []);
        $session_hse = Session::get('hse_form_data', []);
        $session_rhc = Session::get('rhc_form_data', []);
        $session_weather = Session::get('weatherConditions_form_data', []);
        $session_dailyActivity = Session::get('dailyActivity_form_data', []);
        //dd($session_operation);
        DB::beginTransaction();
        try {
            $voyage = Voyage::create([
                'date' => $session_voyage['date'] ?? now(),
                'boat_id' => $session_voyage['boat_id'],
                'location' => $session_voyage['location'] ?? null,
                'destination' => $session_voyage['destination'] ?? null,
                'eta' => $session_voyage['eta'] ?? null,
                'miles' => $session_voyage['miles'] ?? null,
                'fifi' => $session_voyage['fifi'] ?? null,
                'ais' => $session_voyage['ais'] ?? null,
                'band_landing' => $session_voyage['band_landing'] ?? null,
                'passagers' => $session_voyage['passagers'] ?? null,
                'user_id' => auth()->id(),
            ]);
           
            Pob::create([
                'voyage_id' => $voyage->id,
                'crew' => $session_pob['crew'],
                'client' => $session_pob['client'] ?? null,
                'visitor' => $session_pob['visitor'] ?? null,
                'cartering' => $session_pob['cartering'] ?? null,
            ]);

            $i=0;
            $rank=null;$nom=null;$postnom=null;
            foreach ($session_equipage as $equipage) {
                if ($i==0)
                    $rank=$equipage;
                else if ($i==1)
                    $nom=$equipage;
                else if ($i==2)
                    $postnom=$equipage;
                else if ($i==3){
                    $detail=$equipage;
                    if (!empty($rank) && (isset($nom) || isset($postnom))) {
                        Equipage::create([
                            'voyage_id' => $voyage->id,
                            'rank' => $rank,
                            'nom' => $nom,
                            'postnom' => $postnom,
                        ]);
                    }
                    $i=-1;
                }
                $i++;
            } 

            /*$i=0;$champ='';
            foreach ($session_operation as $operation) {
                if($i==0)
                    $from=$operation;
                else if ($i==1)
                    $to=$operation;
                else if ($i==2)
                    $time=$operation;
                else if ($i==3)
                    $activity=$operation;
                else if ($i==4)
                    $champ=$operation;
                else if ($i==5){
                    $detail=$operation;
                    if(!empty($from) && !empty($to) && !empty($time) && !empty($activity)){
                        Operation::create([
                            'voyage_id' => $voyage->id,
                            'from' => $from,
                            'to' => $to,
                            'time' => $time, 
                            'activity' => $activity,
                            'champ' => $champ,
                            'detail' => $detail,
                        ]);
                    }
                    $i=-1;
                }
                $i++;
            } */
            
            /*foreach (array_chunk($session_operation, 6) as $operationGroup) {
                [$from, $to, $time, $activity, $champ, $detail] = $operationGroup;
            
                if (!empty($from) && !empty($to) && !empty($time) && !empty($activity)) {
                    Operation::create([
                        'voyage_id' => $voyage->id,
                        'from' => $from,
                        'to' => $to,
                        'time' => $time,
                        'activity' => $activity,
                        'champ' => $champ,
                        'detail' => $detail,
                    ]);
                }
            }*/

            foreach (array_chunk($session_operation, 6) as $operationGroup) {
                if (count($operationGroup) < 5) continue; // il faut au moins 5 éléments obligatoires
            
                [$from, $to, $time, $activity, $champ] = array_slice($operationGroup, 0, 5);
                $detail = $operationGroup[5] ?? null; // prend le 6ème si présent
            
                if (!empty($from) && !empty($to) && !empty($time) && !empty($activity) && !empty($champ)) {
                    Operation::create([
                        'voyage_id' => $voyage->id,
                        'from' => $from,
                        'to' => $to,
                        'time' => $time,
                        'activity' => $activity,
                        'champ' => $champ,
                        'detail' => $detail,
                    ]);
                }
            }            
        
            $i=0;
            foreach ($session_lifting as $lifting) {
                if($i==0)
                    $quantity=$lifting;
                else if ($i==1)
                    $weight=$lifting;
                else if ($i==2)
                    $champ=$lifting;
                else if ($i==3)
                    $operation=$lifting;
                else if ($i==4){
                    $detail=$lifting;
                    if(!empty($quantity) && !empty($weight) && !empty($champ) && !empty($operation)){
                        Lifting::create([
                            'voyage_id' => $voyage->id,
                            'quantite' => $quantity,
                            'weight' => $weight,
                            'champ' => $champ,
                            'operation' => $operation,                          
                            'details' => $detail,
                        ]);
                    }
                    $i=-1;
                }
                $i++;
            }

            /*$i=0;
            $received=null;$delivered=null;$produced=null;$consumption=null;$correction=null;
            foreach ($session_rob as $rob) {
                if($i==0)
                    $product=$rob;
                else if ($i==1)
                    $jourj_1=$rob;
                else if ($i==2)
                    $received=$rob;
                else if ($i==3)
                    $delivered=$rob;
                else if ($i==4)
                    $produced=$rob;
                else if ($i==5)
                    $consumption=$rob;
                else if ($i==6)
                    $correction=$rob;
                else if ($i==7){
                    $jourj=$rob;
                    if(!empty($product) && !empty($jourj_1) && !empty($jourj)){
                        Rob::create([
                            'voyage_id' => $voyage->id,
                            'product' => $product,
                            'jourj-1' => $jourj_1,
                            'received' => $received,
                            'delivered' => $delivered,        
                            'produced' => $produced,    
                            'consumption' => $consumption,        
                            'correction' => $correction,                
                            'jourj' => $jourj,
                        ]);
                    }
                    $i=-1;
                }
                $i++;
            } */
            
            foreach (array_chunk($session_rob, 8) as $robGroup) {
                [$product, $jourj_1, $received, $delivered, $produced, $consumption, $correction, $jourj] = $robGroup;
            
                if (!empty($product) && !empty($jourj_1) && !empty($jourj)) {
                    Rob::create([
                        'voyage_id' => $voyage->id,
                        'product' => $product,
                        'jourj-1' => $jourj_1,
                        'received' => $received,
                        'delivered' => $delivered,
                        'produced' => $produced,
                        'consumption' => $consumption,
                        'correction' => $correction,
                        'jourj' => $jourj,
                    ]);
                }
            }
            
                        
            Hse::create([
                'voyage_id' => $voyage->id,
                'injury' => $session_hse['injury'] ?? null,
                'sea_state' => $session_hse['sea_state'] ?? null,
                'pollution' => $session_hse['pollution'] ?? null,
                'damage' => $session_hse['damage'] ?? null,
                'near_miss' => $session_hse['near_miss'] ?? null,
                'illness' => $session_hse['illness'] ?? null,
                'permit_to_work' => $session_hse['permit_to_work'] ?? null,
                'drill' => $session_hse['drill'] ?? null,
                'safety_meeting' => $session_hse['safety_meeting'] ?? null,
            ]);

            /*$i=0;
            $am=null;$pm=null;
            foreach ($session_rhc as $rhc) {
                if($i==0)
                    $machinery=$rhc;
                else if ($i==1)
                    $disponibility=$rhc;
                else if ($i==2)
                    $jourj_1=$rhc;
                else if ($i==3)
                    $jourj=$rhc;
                else if ($i==4)
                    $rh=$rhc;
                else if ($i==5)
                    $stby=$rhc;
                else if ($i==6)
                    $am=$rhc;
                else if ($i==7){
                    $pm=$rhc;
                    if(!empty($machinery) && !empty($disponibility) && !empty($jourj_1)
                        && !empty($jourj) && !empty($rh) && !empty($stby)){
                        Rhc::create([
                            'voyage_id' => $voyage->id,
                            'machinery' => $machinery,
                            'disponibility' => $disponibility,
                            'jourj_1' => $jourj_1,
                            'jourj' => $jourj,                          
                            'rh' => $rh,
                            'stby' => $stby,
                            'am' => $am,
                            'pm' => $pm,
                        ]);
                    }
                    $i=-1;
                }
                $i++;
            }*/

            foreach (array_chunk($session_rhc, 8) as $rhcGroup) {
                [$machinery, $disponibility, $jourj_1, $jourj, $rh, $stby, $am, $pm] = $rhcGroup;
            
                if (!empty($machinery) && !empty($disponibility) && !empty($jourj_1)
                    && !empty($jourj) && !empty($rh) && !empty($stby)) {
                    Rhc::create([
                        'voyage_id' => $voyage->id,
                        'machinery' => $machinery,
                        'disponibility' => $disponibility,
                        'jourj_1' => $jourj_1,
                        'jourj' => $jourj,
                        'rh' => $rh,
                        'stby' => $stby,
                        'am' => $am,
                        'pm' => $pm,
                    ]);
                }
            }            
           
            WeatherConditions::create([
                'voyage_id' => $voyage->id,
                'weather' => $session_weather['weather'] ?? null,
                'sea_state' => $session_weather['sea_state'] ?? null,
                'wind_dir' => $session_weather['wind_dir'] ?? null,
                'wind_force' => $session_weather['wind_force'] ?? null,
                'current_dir' => $session_weather['current_dir'] ?? null,
                'current_speed' => $session_weather['current_speed'] ?? null,
                'visibility' => $session_weather['visibility'] ?? null,
            ]);

            DaillyActivity::create([
                'voyage_id' => $voyage->id,
                'details' => $session_dailyActivity['details'] ?? null,
            ]);

            DB::commit();
            
            // Nettoyer la session après l'enregistrement
            Session::forget(['voyage_form_data', 'pob_form_data', 'equipage_form_data','operation_form_data', 
            'lifting_form_data', 'rob_form_data', 'hse_form_data', 'rhc_form_data', 'weatherConditions_form_data', 'dailyActivity_form_data']);

            return redirect()->route('filament.admin.resources.voyages.index')
                ->with('success', 'Enregistrement effectué avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            return back()->withErrors(['error' => 'Une erreur est survenue, la transaction a été annulée.']);
        }
    }
}
