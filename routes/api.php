<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChefEquipeController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\PointageController;
use App\Http\Controllers\PresenceController;

// 1. Les adresses pour les Chefs d'Équipe (Chantier, Atelier - Vernis, Aluminium...)
Route::get('/chefs', [ChefEquipeController::class, 'index']);
Route::post('/chefs', [ChefEquipeController::class, 'store']);

// 2. Les adresses pour les Employés
Route::get('/employes', [EmployeController::class, 'index']);
Route::post('/employes', [EmployeController::class, 'store']);

// 3. Les adresses pour la Feuille de Présence (Style Excel jour par jour)
Route::post('/presence/charger', [PresenceController::class, 'chargerFeuille']);
Route::post('/presence/sauvegarder', [PresenceController::class, 'saveFeuille']);

// 4. Les adresses pour le Calculateur de Salaire (Cumul des heures)
Route::post('/pointage/calculer', [PointageController::class, 'calculerPaie']);
Route::post('/pointage/enregistrer', [PointageController::class, 'store']);