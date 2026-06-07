<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\ChefEquipeController; // Importation du contrôleur des chefs d'équipe
use App\Http\Controllers\PointageController;

/*
|--------------------------------------------------------------------------
| Web Routes - WorkSync (Multi-utilisateur)
|--------------------------------------------------------------------------
*/

// 1. Page d'accueil : redirige vers le login
Route::get('/', function () {
    return redirect()->route('login');
});

// =========================================================================
// 🔒 ZONE SÉCURISÉE (L'utilisateur doit être connecté)
// =========================================================================
Route::middleware(['auth'])->group(function () {

    // 📊 ACCÈS : ADMIN et CHEF uniquement
    Route::middleware(['role:admin,chef'])->group(function () {

        // Tableau de bord
        Route::get('/dashboard', function () {
            $employeesCount = DB::table('employes')->count();
            $employees = collect(array_fill(0, $employeesCount, null));
            return view('dashboard', compact('employees'));
        })->name('dashboard');

        // Feuille de pointage
        Route::get('/pointage', function () {
            return view('pointage');
        })->name('pointage');

        // Page Rapport & Paie
        Route::get('/rapport-paie', function () {
            return view('rapport-paie');
        })->name('rapport.paie');

        // ✅ Récupérer les pointages par date dynamique (AJAX)
        Route::get('/api/pointages/du-jour', function (Request $request) {
            $date = $request->query('date', now()->format('Y-m-d'));

            $pointages = DB::table('pointages_quotidiens')
                ->join('employes', 'pointages_quotidiens.employe_id', '=', 'employes.id')
                ->whereDate('pointages_quotidiens.date_pointage', $date)
                ->select('employes.prenom', 'employes.nom', 'pointages_quotidiens.*')
                ->get();

            return response()->json($pointages);
        });

        // ✅ Enregistrer un pointage (AJAX)
        Route::post('/api/pointages/enregistrer', function (Request $request) {
            $request->validate([
                'employe_id'           => 'required',
                'date_pointage'        => 'required|date',
                'heures_normales'      => 'required|numeric',
                'heures_supplementaires' => 'required|numeric',
                'panier'               => 'required|numeric',
                'prime_chantier'       => 'required|boolean',
            ]);

            DB::table('pointages_quotidiens')->updateOrInsert(
                [
                    'employe_id'    => $request->employe_id,
                    'date_pointage' => $request->date_pointage,
                ],
                [
                    'heures_normales'        => $request->heures_normales,
                    'heures_supplementaires' => $request->heures_supplementaires,
                    'panier'                 => $request->panier,
                    'prime_chantier'         => $request->prime_chantier,
                    'created_at'             => now(),
                    'updated_at'             => now(),
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Pointage enregistré avec succès !'
            ]);
        });

        // Récupérer la liste des employés (AJAX - pour le <select>)
        Route::get('/api/employes', function () {
            $employes = DB::table('employes')
                ->select('id', 'prenom', 'nom')
                ->orderBy('nom')
                ->get();

            return response()->json($employes);
        });

        // Routes du PointageController
        Route::post('/pointage/recapitulatif', [PointageController::class, 'genererRecapitulatif']);
        Route::post('/pointage/cloturer',      [PointageController::class, 'cloturerMois']);

        // Liste de présence
        Route::get('/presence', function () {
            return view('presence');
        })->name('presence');

    });

    // 👷 ACCÈS : ADMIN uniquement (Gestion globale)
    Route::middleware(['role:admin'])->group(function () {
        
        // Vue de gestion des employés et chefs
        Route::get('/employees', function () {
            return view('employees');
        })->name('employees');

        // 🆕 API AJAX : Gestion des Chefs d'Équipe par l'Admin
        Route::get('/api/chefs', [ChefEquipeController::class, 'index']);      // Lister les chefs
        Route::post('/api/chefs', [ChefEquipeController::class, 'store']);     // Ajouter un chef + son compte User
        Route::put('/api/chefs/{id}', [ChefEquipeController::class, 'update']); // Modifier un chef
        Route::delete('/api/chefs/{id}', [ChefEquipeController::class, 'destroy']); // Supprimer un chef en cascade
    });

    // 👤 ACCÈS : EMPLOYE uniquement
    Route::middleware(['role:employe'])->group(function () {
        Route::get('/mon-espace', function () {
            return "Bienvenue dans votre espace employé (En cours de développement)";
        })->name('employe.espace');
    });

});

// Auth (Login, Register, Logout...)
require __DIR__.'/auth.php';