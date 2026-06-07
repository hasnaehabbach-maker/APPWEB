<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Table des Chefs d'Équipe (Chantier ou Spécialités d'Atelier)
        Schema::create('chefs_equipe', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('poste'); // Ex: Chef d'Équipe
            // Hna f blast Enum simple, n-khlloha string bach t-kteb: "Chantier", "Atelier - Aluminium", "Atelier - Vernis", "Atelier - Aides" etc.
            $table->string('type_affectation'); 
            $table->decimal('taux_horaire', 8, 2); 
            $table->timestamps();
        });

        // 2. Table des Employés
        Schema::create('employes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chef_equipe_id')->nullable()->constrained('chefs_equipe')->onDelete('set null');
            $table->string('nom');
            $table->string('prenom');
            $table->string('poste'); // Ex: Ouvrier, Aide, Vernisseur...
            $table->decimal('taux_horaire', 8, 2); // Taux horaire fixe dialo
            $table->string('type_affectation'); // Idem: suit l'affectation ou l'atelier spécifique
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        // 3. Table des Pointages Mensuels (Calcul Salaire simple par les Heures)
        Schema::create('pointages_mensuels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employes')->onDelete('cascade');
            $table->string('mois'); // Format: 'YYYY-MM'
            $table->integer('total_heures_sans_dimanche')->default(0); // Somme des heures normales kheddamine
            $table->integer('heures_dimanche')->default(0); // Juste pour la vérification
            $table->integer('heures_dejeuner')->default(0); // Juste pour la vérification
            $table->decimal('total_payer', 10, 2); // Calcul final: (Total Heures kheddam) * Taux Horaire
            $table->timestamps();
        });

        // 4. Table Feuille de Présence (Suivi et vérification jour par jour)
        Schema::create('feuilles_presence', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employes')->onDelete('cascade');
            $table->date('date_jour');
            $table->string('slot_heures')->default('0'); // Ch7al men sa3a kheddam f dak l-nhar (Ex: "8", "10", "A" pour Absent)
            $table->string('statut')->default('present'); // present, absent, conge, dimanche
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feuilles_presence');
        Schema::dropIfExists('pointages_mensuels');
        Schema::dropIfExists('employes');
        Schema::dropIfExists('chefs_equipe');
    }
};