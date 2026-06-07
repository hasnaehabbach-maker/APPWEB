<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\PointageMensuel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PointageController extends Controller
{
    
    public function genererRecapitulatif(Request $request)
{
    $request->validate([
        'employe_id' => 'required|exists:employes,id',
        'mois'       => 'required|string',
    ]);

    $employe     = Employe::findOrFail($request->employe_id);
    $tauxHoraire = $employe->taux_horaire;

    $detailsJours = DB::table('pointages_quotidiens')
        ->where('employe_id', $request->employe_id)
        ->where('date_pointage', 'like', $request->mois . '%')
        ->orderBy('date_pointage', 'asc')
        ->get();

    // ✅ Colonnes qui matchent ta vraie table
    $totalHN     = $detailsJours->sum('heures_normales');
    $totalHD     = $detailsJours->sum('heures_supplementaires');
    $totalPanier = $detailsJours->sum('panier');
    $joursPrime  = $detailsJours->where('prime_chantier', 1)->count();

    $montantPrimeTotal = $joursPrime * 100;
    $salaireHN         = $totalHN     * $tauxHoraire;
    $salaireHD         = $totalHD     * ($tauxHoraire * 1.5);
    $valeurPanier      = $totalPanier * 30;
    $salaireFinal      = $salaireHN + $salaireHD + $valeurPanier + $montantPrimeTotal;

    return response()->json([
        'success' => true,
        'employe' => $employe,
        'details' => $detailsJours,
        'cumuls'  => [
            // Noms qui matchent les colonnes de ta table pour la clôture
            'total_heures_sans_dimanche' => $totalHN,
            'heures_dimanche'            => $totalHD,
            'heures_dejeuner'            => $totalPanier,
            'jours_prime'                => $joursPrime,
            'taux_horaire'               => $tauxHoraire,
            'total_payer'                => $salaireFinal,
        ]
    ]);
}

    // (Clôturer le mois)
    public function cloturerMois(Request $request)
{
    $request->validate([
        'employe_id'                 => 'required|exists:employes,id',
        'mois'                       => 'required|string',
        'total_heures_sans_dimanche' => 'required|numeric',
        'heures_dimanche'            => 'required|numeric',
        'heures_dejeuner'            => 'required|numeric',
        'total_payer'                => 'required|numeric',
    ]);

    $pointageMensuel = PointageMensuel::updateOrCreate(
        [
            'employe_id' => $request->employe_id,
            'mois'       => $request->mois,
        ],
        [
            'total_heures_sans_dimanche' => $request->total_heures_sans_dimanche,
            'heures_dimanche'            => $request->heures_dimanche,
            'heures_dejeuner'            => $request->heures_dejeuner,
            'total_payer'                => $request->total_payer,
        ]
    );

    return response()->json([
        'success'  => true,
        'message'  => 'Le mois a été clôturé avec succès !',
        'pointage' => $pointageMensuel
    ]);
}
}