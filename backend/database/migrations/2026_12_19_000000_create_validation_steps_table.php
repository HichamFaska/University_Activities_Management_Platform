<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {
        Schema::create('validation_steps', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('role_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('order');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('order');
        });
    }

    public function down(): void {
        Schema::dropIfExists('validation_steps');
    }
};
