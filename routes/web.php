<?php

use App\Filament\Pages\ViewBoatVoyage;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/voyages/create', function () {
    return redirect()->route('filament.admin.resources.voyages.create');
})->name('voyages.create');
Route::get('/voyages', function () {
    return redirect()->route('filament.admin.resources.voyages.index');
})->name('voyages.index');
Route::get('/pobs/create', function () {
    return redirect()->route('filament.admin.resources.pobs.create');
})->name('pobs.create');
Route::get('/equipages/create', function () {
    return redirect()->route('filament.admin.resources.equipages.create');
})->name('equipages.create');
Route::get('/operations/create', function () {
    return redirect()->route('filament.admin.resources.operations.create');
})->name('operations.create');
Route::get('/robs/create', function () {
    return redirect()->route('filament.admin.resources.robs.create');
})->name('robs.create');
Route::get('/liftings/create', function () {
    return redirect()->route('filament.admin.resources.liftings.create');
})->name('liftings.create');
Route::get('/hses/create', function () {
    return redirect()->route('filament.admin.resources.hses.create');
})->name('hses.create');
Route::get('/rhcs/create', function () {
    return redirect()->route('filament.admin.resources.rhcs.create');
})->name('rhcs.create');
Route::get('/weather-conditions/create', function () {
    return redirect()->route('filament.admin.resources.weather-conditions.create');
})->name('weather-conditions.create');
Route::get('/dailly-activities/create', function () {
    return redirect()->route('filament.admin.resources.dailly-activities.create');
})->name('dailly-activities.create');
Route::get('/save-boat-report', function () {
    return redirect()->route('filament.admin.resources.reports.saveboatreport');
})->name('reports_saveboatreport');
