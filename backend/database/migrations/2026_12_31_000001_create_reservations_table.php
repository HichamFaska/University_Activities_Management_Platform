<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('salle_id')
                ->constrained('salles')
                ->restrictOnDelete();

            $table->foreignId('activity_id')
                ->constrained('activities')
                ->cascadeOnDelete();

            $table->foreignId('requested_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('decided_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('motif')->nullable();

            $table->dateTime('start_at');
            $table->dateTime('end_at');

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'cancelled',
            ])->default('pending');

            $table->text('decision_comment')->nullable();
            $table->timestamp('decided_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['salle_id', 'start_at', 'end_at']);
            $table->index(['status', 'start_at']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('reservations');
    }
};
