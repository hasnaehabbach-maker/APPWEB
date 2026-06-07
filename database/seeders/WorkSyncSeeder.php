<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ChefsEquipe;
use App\Models\Employe;

class WorkSyncSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Création des Chefs d'Équipe avec leurs spécialités exactes
        $chefChantier = ChefsEquipe::create([
            'nom' => 'Alami',
            'prenom' => 'Youssef',
            'poste' => 'Chef de Chantier',
            'type_affectation' => 'Chantier',
            'taux_horaire' => 45.00
        ]);

        $chefAlu = ChefsEquipe::create([
            'nom' => 'Benjelloun',
            'prenom' => 'Hamid',
            'poste' => 'Chef d\'Atelier',
            'type_affectation' => 'Atelier - Aluminium',
            'taux_horaire' => 40.00
        ]);

        $chefVernis = ChefsEquipe::create([
            'nom' => 'Tazi',
            'prenom' => 'Karim',
            'poste' => 'Chef d\'Atelier',
            'type_affectation' => 'Atelier - Vernis',
            'taux_horaire' => 42.00
        ]);

        // 2. Création des Employés liés à leurs chefs et spécialités respectifs
        Employe::create([
            'chef_equipe_id' => $chefChantier->id,
            'nom' => 'Amine',
            'prenom' => 'Mohamed',
            'poste' => 'Maçon',
            'taux_horaire' => 25.00,
            'type_affectation' => 'Chantier'
        ]);

        Employe::create([
            'chef_equipe_id' => $chefAlu->id,
            'nom' => 'Noureddine',
            'prenom' => 'Said',
            'poste' => 'Aide Aluminium',
            'taux_horaire' => 20.00,
            'type_affectation' => 'Atelier - Aluminium'
        ]);

        Employe::create([
            'chef_equipe_id' => $chefVernis->id,
            'nom' => 'Idrissi',
            'prenom' => 'Rachid',
            'poste' => 'Vernisseur',
            'taux_horaire' => 22.50,
            'type_affectation' => 'Atelier - Vernis'
        ]);
    }
}