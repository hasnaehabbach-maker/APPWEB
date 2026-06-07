<?php

namespace App\Http\Controllers;

use App\Models\ChefsEquipe;
use App\Models\User; // Obligatoire pour pouvoir créer le compte d'accès
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Pour crypter le mot de passe du Chef

class ChefEquipeController extends Controller
{
    // Lister tous les chefs d'équipe (Chantier, Atelier - Vernis, Aluminium...)
    public function index()
    {
        return response()->json(ChefsEquipe::all());
    }

    // Ajouter un nouveau Chef d'équipe ET lui créer son compte d'accès automatiquement
    public function store(Request $request)
    {
        // 1. Validation des données du formulaire (On ajoute l'email pour le login)
        $validated = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'poste' => 'required|string', // Ex: Chef d'Équipe, Responsable
            'type_affectation' => 'required|string', // Ex: "Chantier", "Atelier"
            'taux_horaire' => 'required|numeric',
            'email' => 'required|email|unique:users,email' // Ajouté pour le compte d'accès unique
        ]);

        // 2. Création du profil réel dans la table 'chefs_equipe'
        $chef = ChefsEquipe::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'poste' => $validated['poste'],
            'type_affectation' => $validated['type_affectation'],
            'taux_horaire' => $validated['taux_horaire'],
        ]);

        // 3. Création AUTOMATIQUE du compte utilisateur lié dans la table 'users'
        User::create([
            'name' => $chef->prenom . ' ' . $chef->nom, // Nom complet
            'email' => $validated['email'],             // Son email de connexion
            'password' => Hash::make('12345678'),       // Mot de passe par défaut (à modifier plus tard)
            'role' => 'chef',                           // Définition stricte du rôle
            'chef_equipe_id' => $chef->id,              // Le lien magique qui relie le compte au vrai chef
            'employe_id' => null                        // Nul car c'est un chef, pas un simple employé
        ]);

        return response()->json(['success' => true, 'chef' => $chef]);
    }

    // 🟨 MODIFIER un chef d'équipe existant et mettre à jour son compte lié
    public function update(Request $request, $id)
    {
        $chef = ChefsEquipe::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'poste' => 'required|string',
            'type_affectation' => 'required|string',
            'taux_horaire' => 'required|numeric',
        ]);

        // Mise à jour de la table 'chefs_equipe'
        $chef->update($validated);

        // Mise à jour automatique du nom dans la table 'users' pour garder la cohérence
        $user = User::where('chef_equipe_id', $id)->first();
        if ($user) {
            $user->update([
                'name' => $validated['prenom'] . ' ' . $validated['nom']
            ]);
        }

        return response()->json(['success' => true, 'chef' => $chef]);
    }

    // 🟥 SUPPRIMER un chef d'équipe et son compte d'accès utilisateur en cascade
    public function destroy($id)
    {
        $chef = ChefsEquipe::findOrFail($id);

        // 1. Supprimer d'abord le compte utilisateur lié dans la table 'users'
        User::where('chef_equipe_id', $id)->delete();

        // 2. Supprimer le profil dans la table 'chefs_equipe'
        $chef->delete();

        return response()->json(['success' => true, 'message' => 'Chef d\'équipe et son compte utilisateur supprimés avec succès']);
    }
}