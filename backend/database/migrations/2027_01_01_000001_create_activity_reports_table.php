<?php

use App\Enums\ValidationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {
        Schema::create('activity_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activity_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('content');

            $table->enum('decision', array_column(ValidationStatus::cases(), 'value'))
                ->default(ValidationStatus::default()->value);

            $table->foreignId('validator_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('comments')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();

            $table->index(['activity_id', 'decision']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('activity_reports');
    }
};
