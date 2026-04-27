<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\DechargeController;

// Page d'accueil / Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Routes pour le Parc Info
Route::post('equipments/import', [EquipmentController::class, 'importCsv'])->name('equipments.import');
Route::resource('equipments', EquipmentController::class);
Route::get('equipments/{id}/assign', [EquipmentController::class, 'assign'])->name('equipments.assign');
Route::post('equipments/{id}/assign', [EquipmentController::class, 'storeAssign'])->name('equipments.storeAssign');

// Route pour les Utilisateurs (C'est celle qui manquait !)
Route::resource('utilisateurs', UtilisateurController::class);

// Routes pour la Maintenance
Route::resource('incidents', IncidentController::class);
Route::resource('interventions', InterventionController::class);

// Routes pour la Logistique (Stock)
Route::resource('articles', ArticleController::class);
Route::resource('decharges', DechargeController::class);