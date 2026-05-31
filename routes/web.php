<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\FactureController;
use Illuminate\Support\Facades\Route;

// Authentification
require __DIR__.'/auth.php';

// Routes protégées
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('ventes', VenteController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('locations', LocationController::class);
    Route::resource('vehicules', VehiculeController::class);
    
    Route::get('/facture/vente/{id}', [FactureController::class, 'vente'])->name('facture.vente');
    Route::get('/locations/{id}/facture', [LocationController::class, 'facture'])->name('locations.facture');
});