<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pointages_quotidiens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employes')->onDelete('cascade');
            $table->date('date_pointage');
            $table->decimal('heures_normales', 5, 2)->default(8);
            $table->decimal('heures_supplementaires', 5, 2)->default(0);
            $table->integer('panier')->default(1);
            $table->boolean('prime_chantier')->default(false);
            $table->timestamps();

            // Un employé = un seul pointage par jour
            $table->unique(['employe_id', 'date_pointage']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('pointages_quotidiens');
    }
};