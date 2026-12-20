<?php

use App\Enums\ValidationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {
        Schema::create('activity_validations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activity_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('step_id')
                ->constrained('validation_steps')
                ->restrictOnDelete();

            $table->foreignId('validator_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->enum('decision', array_column(ValidationStatus::cases(), 'value'))
                ->default(ValidationStatus::default()->value);
                
            $table->text('comments')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();

            $table->unique(['activity_id', 'step_id']);
            $table->index(['validator_id', 'decision']);
            $table->index(['activity_id', 'decision']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('activity_validations');
    }
};
