<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {
        Schema::create('permission_position', function (Blueprint $table) {
            $table->foreignId('permission_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('position_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->primary(['permission_id', 'position_id']);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('permission_position');
    }
};
