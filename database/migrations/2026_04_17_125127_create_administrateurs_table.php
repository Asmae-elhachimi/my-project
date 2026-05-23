<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('administrateurs', function (Blueprint $table) {
            $table->increments('ID_Utilisateur'); // Primary Key
            $table->string('Nom', 100);
            $table->string('Email', 100)->unique();
            $table->string('Mot_de_Passe', 255);
            $table->dateTime('Date_Creation')->useCurrent();

            // Laravel timestamps (اختياري ولكن مفيد)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('administrateurs');
    }
};