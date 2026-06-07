<?php

namespace App\Http\Controllers;

use App\Models\FeuillePresence;
use App\Models\Employe;
use Illuminate\Http\Request;

class PresenceController extends Controller
{
    // Charger la feuille de présence d'un mois pour un employé
    public function chargerFeuille(Request $request)
    {
        $request->validate([
            'employe_id' => 'required|exists:employes,id',
            'mois' => 'required|string' // Format YYYY-MM
        ]);

        $presences = FeuillePresence::where('employe_id', $request->employe_id)
            ->where('date_jour', 'like', $request->mois . '%')
            ->get();

        return response()->json($presences);
    }

    // Sauvegarder instantanément une case modifiée (quand on change les heures d'un jour)
    public function saveFeuille(Request $request)
    {
        $request->validate([
            'employe_id' => 'required|exists:employes,id',
            'date_jour' => 'required|date',
            'slot_heures' => 'required|string', // Ex: "8", "10", "A"
            'statut' => 'required|string' // present, absent, conge, dimanche
        ]);

        $presence = FeuillePresence::updateOrCreate(
            [
                'employe_id' => $request->employe_id,
                'date_jour' => $request->date_jour
            ],
            [
                'slot_heures' => $request->slot_heures,
                'statut' => $request->statut,
                'note' => $request->note
            ]
        );

        return response()->json(['success' => true, 'presence' => $presence]);
    }
}