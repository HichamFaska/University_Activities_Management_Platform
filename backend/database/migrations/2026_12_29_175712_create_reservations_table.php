<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('salle_id')
                ->constrained('salles')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Informations de réservation
            $table->string('title');
            $table->text('description')->nullable();

            // Dates et horaires
            $table->dateTime('start_time');
            $table->dateTime('end_time');

            // Statut
            $table->string('status')->default('pending');

            $table->timestamps();

            // Index pour faciliter les recherches
            $table->index(['salle_id', 'start_time', 'end_time']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};

