<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_inventory_id')
                ->constrained('patient_inventories')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Snapshot of stock before/after this adjustment
            $table->integer('previous_stock');
            $table->integer('adjustment');     // positive = added, negative = removed
            $table->integer('new_stock');

            $table->enum('reason', ['refill', 'correction', 'restock_approval', 'other'])
                ->default('refill');

            $table->string('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};