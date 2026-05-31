<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventes', function (Blueprint $table) {
            $table->id();

            $table->string('nom_client');
            $table->string('marque_vehicule');
            $table->string('modele_vehicule');

            $table->integer('prix_vente');

            $table->date('date_heure_vente');

            $table->string('vendeur_nom');
            $table->string('vendeur_prenom');

            $table->string('mode_paiement')->nullable();
            $table->string('devise')->default('XOF');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventes');
    }
};