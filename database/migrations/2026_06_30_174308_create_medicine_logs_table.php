<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('medicine_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_medicine_id')
                ->constrained('user_medicines')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('status', [
                'taken',
                'skipped',
                'missed',
            ]);

            // Reason when a dose is skipped
            $table->string('skip_reason')->nullable();

            // When the action was recorded
            $table->timestamp('logged_at');

            // When the dose was scheduled
            $table->timestamp('scheduled_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_logs');
    }
};