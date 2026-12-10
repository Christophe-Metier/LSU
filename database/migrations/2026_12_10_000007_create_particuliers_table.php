<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * PARTICULIER hérite de USER (héritage XT) : user_id unique.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('particuliers', function (Blueprint $table) {
            $table->id();
            $table->string('particulier_nom', 64);
            $table->string('particulier_prenom', 64);
            $table->boolean('particulier_recherche');
            // Texte et non INT : un numéro commence par 0 (06…, 01…).
            $table->string('particulier_telephone', 20);
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('particuliers');
    }
};
