<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ORGANISATION 0,n — reside — 1,1 ADRESSE
 * PARTICULIER 0,n — est_situe_a — 1,1 ADRESSE
 * Une adresse appartient soit à une organisation, soit à un particulier :
 * les deux clés sont donc facultatives (avec les deux NOT NULL du script Looping,
 * une adresse devrait appartenir aux deux à la fois).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adresses', function (Blueprint $table) {
            $table->id();
            $table->integer('adresse_numero')->nullable();
            $table->string('adresse_rue', 128)->nullable();
            $table->string('adresse_complement', 64)->nullable();
            // Texte et non INT : un code postal peut commencer par 0 (01000).
            $table->string('adresse_code_postal', 10);
            $table->string('adresse_ville', 64);
            $table->string('adresse_pays', 64);
            $table->decimal('adresse_latitude', 10, 7)->nullable();
            $table->decimal('adresse_longitude', 10, 7)->nullable();
            $table->foreignId('organisation_id')->nullable()->constrained('organisations')->cascadeOnDelete();
            $table->foreignId('particulier_id')->nullable()->constrained('particuliers')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adresses');
    }
};
