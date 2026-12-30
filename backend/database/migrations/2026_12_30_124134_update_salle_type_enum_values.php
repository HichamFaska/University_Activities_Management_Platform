<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            $table->enum('type', [
                'amphi',
                'salle_cours',
                'salle_conference',
                'laboratoire',
                'espace',
                'atelier',
                'salle_specialisee',
                'salle_polyvalente',
                'centre_calcul',
            ])->default('salle_cours')->change();
        });
    }

    public function down(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            $table->enum('type', [
                'amphi',
                'salle_cours',
                'salle_conference',
                'laboratoire',
                'espace',
            ])->default('salle_cours')->change();
        });
    }
};