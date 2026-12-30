<?php

use App\Enums\ReclamationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {
        Schema::create('reclamations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('sujet');
            $table->text('message');
            $table->enum('statut', array_column(ReclamationStatus::cases(), 'value'))
                ->default(ReclamationStatus::default()->value);
            $table->timestamps();

            $table->index(['user_id', 'statut']);
            $table->index('statut');
        });
    }

    public function down(): void {
        Schema::dropIfExists('reclamations');
    }
};
