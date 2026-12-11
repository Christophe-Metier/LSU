<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Espèce de la race (chien, chat ou nac), pour conseiller des races à la fin du questionnaire.
 * À reporter dans le MCD (entité RACE : race_espece VARCHAR(16)).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('races', function (Blueprint $table) {
            $table->string('race_espece', 16)->nullable()->index()->after('race_nom');
        });
    }

    public function down(): void
    {
        Schema::table('races', function (Blueprint $table) {
            $table->dropIndex(['race_espece']);
            $table->dropColumn('race_espece');
        });
    }
};
