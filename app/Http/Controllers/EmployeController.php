<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\ChefsEquipe;
use App\Models\User; // Obligatoire pour gérer le compte d'accès
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Pour crypter le mot de passe

class EmployeController extends Controller
{
    // Lister tous les employés avec leur chef
    public function index()
    {
        return response()->json(Employe::with('chefEquipe')->get());
    }

    // Lister tous les chefs d'équipe
    public function listeChefs()
    {
        return response()->json(ChefsEquipe::all());
    }

    // Ajouter un nouvel employé ET lui créer son compte d'accès automatiquement
    public function store(Request $request)
    {
        // 1. Validation des données
        $validated = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'poste' => 'required|string', 
            'taux_horaire' => 'required|numeric',
            'type_affectation' => 'required|string', 
            'chef_equipe_id' => 'nullable|exists:chefs_equipe,id',
            'email' => 'required|email|unique:users,email' 
        ]);

        // 2. Création du profil réel dans la table 'employes'
        $employe = Employe::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'poste' => $validated['poste'],
            'taux_horaire' => $validated['taux_horaire'],
            'type_affectation' => $validated['type_affectation'],
            'chef_equipe_id' => $validated['chef_equipe_id'],
        ]);

        // 3. Création AUTOMATIQUE du compte utilisateur lié
        User::create([
            'name' => $employe->prenom . ' ' . $employe->nom, 
            'email' => $validated['email'],                 
            'password' => Hash::make('12345678'), // Mot de passe par défaut pour l'employé          
            'role' => 'employe',                                
            'chef_equipe_id' => null,                       
            'employe_id' => $employe->id                    
        ]);

        return response()->json(['success' => true, 'employe' => $employe]);
    }

    // 🆕 AJOUTER UN CHEF D'ÉQUIPE ET LUI CRÉER SON COMPTE UTILISATEUR
    public function storeChef(Request $request)
    {
        // 1. Validation des champs du modal "Nouveau Chef d'Équipe"
        $validated = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email|unique:users,email', // L'email de connexion doit être unique
            'poste' => 'required|string',
            'type_affectation' => 'required|string', // Reçoit l'affectation (Chantier, etc.)
            'taux_horaire' => 'required|numeric'
        ]);

        // 2. Création dans la table 'chefs_equipe'
        $chef = ChefsEquipe::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'poste' => $validated['poste'],
            'type_affectation' => $validated['type_affectation'],
            'taux_horaire' => $validated['taux_horaire'],
        ]);

        // 3. Création du compte dans la table 'users' avec le rôle 'chef'
        User::create([
            'name' => $chef->prenom . ' ' . $chef->nom,
            'email' => $validated['email'],
            'password' => Hash::make('12345678'), // Le mot de passe que le chef utilisera pour se connecter
            'role' => 'chef', // Affectation du rôle de Chef
            'chef_equipe_id' => $chef->id, // On lie l'utilisateur au chef d'équipe
            'employe_id' => null
        ]);

        return response()->json(['success' => true, 'chef' => $chef, 'message' => 'Le compte Chef d\'Équipe a été créé avec le mot de passe : 12345678']);
    }

    // 🟨 MODIFIER un employé existant et mettre à jour son compte lié
    public function update(Request $request, $id)
    {
        $employe = Employe::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'poste' => 'required|string',
            'taux_horaire' => 'required|numeric',
            'type_affectation' => 'required|string',
            'chef_equipe_id' => 'nullable|exists:chefs_equipe,id'
        ]);

        // Mise à jour de la table 'employes'
        $employe->update($validated);

        // Mise à jour automatique du nom dans la table 'users' pour garder la cohérence
        $user = User::where('employe_id', $id)->first();
        if ($user) {
            $user->update([
                'name' => $validated['prenom'] . ' ' . $validated['nom']
            ]);
        }

        return response()->json(['success' => true, 'employe' => $employe]);
    }

    // 🟥 SUPPRIMER un employé et son compte d'accès en cascade
    public function destroy($id)
    {
        $employe = Employe::findOrFail($id);

        // 1. Supprimer d'abord le compte utilisateur lié dans 'users'
        User::where('employe_id', $id)->delete();

        // 2. Supprimer le profil dans 'employes'
        $employe->delete();

        return response()->json(['success' => true, 'message' => 'Employé supprimé avec succès']);
    }
}