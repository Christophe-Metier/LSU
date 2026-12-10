<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ORGANISATION hérite de USER (héritage XT) : user_id unique.
 * « est » : chaque organisation a un type, un type regroupe plusieurs organisations.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organisations', function (Blueprint $table) {
            $table->id();
            $table->string('organisation_nom', 128)->nullable()->unique();
            // Texte et non INT : un numéro commence par 0 (06…, 01…).
            $table->string('organisation_telephone', 20)->unique();
            $table->foreignId('type_organisation_id')->constrained('type_organisations')->restrictOnDelete();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organisations');
    }
};
