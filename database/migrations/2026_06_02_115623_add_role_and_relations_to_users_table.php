<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
        
            $table->enum('role', ['admin', 'chef', 'employe'])->default('employe')->after('email');

        
            $table->unsignedBigInteger('chef_equipe_id')->nullable()->after('role');
            $table->foreign('chef_equipe_id')->references('id')->on('chefs_equipe')->onDelete('cascade');

            $table->unsignedBigInteger('employe_id')->nullable()->after('chef_equipe_id');
            $table->foreign('employe_id')->references('id')->on('employes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['chef_equipe_id']);
            $table->dropForeign(['employe_id']);
            $table->dropColumn(['role', 'chef_equipe_id', 'employe_id']);
        });
    }
};