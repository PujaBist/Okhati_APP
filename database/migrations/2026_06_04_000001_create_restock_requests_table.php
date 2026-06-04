<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restock_requests', function (Blueprint $table) {
            $table->id();

            // Which pharmacy sent the request
            $table->foreignId('pharmacy_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Which patient the request is for
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Status: pending = notification sent, fulfilled = patient restocked
            $table->enum('status', ['pending', 'fulfilled'])->default('pending');

            // When the notification was sent to the patient
            $table->timestamp('notified_at')->nullable();

            // JSON snapshot of low-stock medicines at the time of request
            // e.g. [{"medicine":"Metformin 500mg","stock":2,"needed":14}]
            $table->json('medicines_snapshot')->nullable();

            $table->timestamps();

            // Prevent duplicate pending requests for same patient+pharmacy
            $table->unique(['pharmacy_id', 'user_id', 'status'], 'unique_pending_restock');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restock_requests');
    }
};
