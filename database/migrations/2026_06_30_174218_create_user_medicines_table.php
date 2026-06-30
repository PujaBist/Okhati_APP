<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_medicines', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Optional link to medicines catalog
            $table->foreignId('medicine_id')
                ->nullable()
                ->constrained('medicines')
                ->nullOnDelete();

            // Store the medicine name whether selected or typed manually
            $table->string('name');

            // e.g. "500mg", "2 tablets"
            $table->string('dosage')->nullable();

            // Storage path of uploaded medicine photo
            $table->string('photo')->nullable();

            // Frequency
            $table->unsignedTinyInteger('frequency_count')->default(1);
            $table->enum('frequency_unit', [
                'daily',
                'weekly',
                'monthly',
            ])->default('daily');

            // Schedule
            $table->date('start_date');
            $table->date('end_date')->nullable();

            // Status
            $table->enum('status', [
                'active',
                'paused',
                'completed',
            ])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_medicines');
    }
};