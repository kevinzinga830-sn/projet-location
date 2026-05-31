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
        Schema::table('locations', function (Blueprint $table) {
            // Ajout des colonnes après date_aller et date_retour
            $table->time('heure_aller')->nullable()->after('date_aller');
            $table->time('heure_retour')->nullable()->after('date_retour');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            // Suppression des colonnes en cas d'annulation
            $table->dropColumn(['heure_aller', 'heure_retour']);
        });
    }
};