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
        Schema::create('reservations', function (Blueprint $table) {

    $table->id('id_reservation');
    $table->foreignId('id_client')->constrained('clients', 'id_client')->onDelete('cascade');
    $table->foreignId('id_vehicule')->constrained('vehicules', 'id_vehicule')->onDelete('cascade');
    $table->date('date_debut');
    $table->date('date_fin');
    $table->enum('statut', ['EnAttente','Active','Validée','Annulée'])->default('EnAttente');
    $table->timestamps();
    // indexes
    $table->index('date_debut');
    $table->index('date_fin');
    $table->index('statut');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
