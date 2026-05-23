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
        Schema::create('factures', function (Blueprint $table) {
             $table->id('id_facture');
            $table->unsignedBigInteger('id_reservation')->unique();
            $table->decimal('prix_ht',10,2);
            $table->decimal('tva',5,2)->default(20.00);
            $table->decimal('prix_ttc',10,2);
            $table->enum('etat_paiement', ['Paye','NonPaye'])->default('NonPaye');
            $table->date('date_facture');
            $table->date('date_paiement')->nullable();
            $table->timestamps();

            $table->foreign('id_reservation')->references('id_reservation')->on('reservations')->onDelete('cascade');
            $table->index('etat_paiement');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
