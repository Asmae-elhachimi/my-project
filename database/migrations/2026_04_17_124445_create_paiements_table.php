<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id('id_paiement');
            $table->unsignedBigInteger('id_reservation');
            $table->decimal('montant', 10,2);
            $table->date('date_paiement')->nullable();
            
            // بدل enum بـ string باش تقبل أي طريقة دفع، مثلا Stripe
            $table->string('methode_paiement', 50)->nullable();
            
            $table->enum('statut', ['Paye','EnAttente','Refuse'])->default('EnAttente');
            $table->timestamps();

            $table->foreign('id_reservation')
                  ->references('id_reservation')
                  ->on('reservations')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};