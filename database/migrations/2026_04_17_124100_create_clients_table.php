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
        Schema::create('clients', function (Blueprint $table) {
    $table->id('id_client');
    $table->string('nom', 50);
    $table->string('prenom', 50);
    $table->string('email')->unique();  
    $table->string('cin', 20)->unique();
    $table->date('cin_valable');
    $table->string('adresse', 60);
    $table->string('permis', 30)->unique();
    $table->date('permis_valable');
    $table->string('passeport', 40)->nullable();
    $table->string('telephone', 20);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
