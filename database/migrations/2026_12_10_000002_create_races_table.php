<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('races', function (Blueprint $table) {
            $table->id();
            $table->string('race_nom', 128);
            $table->string('race_description', 256)->nullable();
            $table->string('race_image', 128);
            $table->string('race_type_poil', 64);
            $table->string('race_origine', 128);
            $table->string('race_gabarit', 64);
            $table->string('race_forme_tete', 64);
            // DECIMAL(3,1) du MCD plafonne à 99,9 : (5,1) laisse de la marge (poids en kg, taille en cm).
            $table->decimal('race_poids_f', 5, 1);
            $table->decimal('race_poids_m', 5, 1);
            $table->decimal('race_taille_f', 5, 1);
            $table->decimal('race_taille_m', 5, 1);
            $table->string('race_autres_noms', 128);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('races');
    }
};
