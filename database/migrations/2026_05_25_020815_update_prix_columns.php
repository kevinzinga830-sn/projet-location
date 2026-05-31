<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicules', function (Blueprint $table) {
            $table->integer('prix_location')->default(0)->change();
            $table->integer('prix_vente')->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('vehicules', function (Blueprint $table) {
            $table->string('prix_location')->change();
            $table->string('prix_vente')->change();
        });
    }
};