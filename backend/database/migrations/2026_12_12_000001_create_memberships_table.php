<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('club_id')->constrained()->cascadeOnDelete();
            $table->date('join_at')->nullable();
            $table->string('status', 256)->default('pending');
            $table->timestamps();

            $table->unique(['user_id', 'club_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('memberships');
    }
};
