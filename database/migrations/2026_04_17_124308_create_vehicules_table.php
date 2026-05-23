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
        Schema::create('vehicules', function (Blueprint $table) {
          $table->id('id_vehicule'); // BIGINT UNSIGNED PRIMARY KEY
             $table->string('marque', 50);
             $table->string('modele', 50);
             $table->string('type', 50);
             $table->integer('prix_min');
             $table->integer('prix_max')->nullable();
             $table->string('image', 255)->nullable();
             $table->string('statut', 50)->default('Disponible');
             $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicules');
    }
};
