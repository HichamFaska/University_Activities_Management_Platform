<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {
        Schema::create('mandates', function (Blueprint $table) {
            $table->foreignId('membership_id')->constrained()->cascadeOnDelete();
            $table->foreignId('position_id')->constrained()->cascadeOnDelete();
            $table->dateTime('start_at');
            $table->date('end_at')->nullable();
            $table->timestamps();

            $table->primary(['membership_id', 'position_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('mandates');
    }
};
