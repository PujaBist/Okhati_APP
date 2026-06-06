<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('low_stock_alerts', function (Blueprint $table) {
            $table->id();
            
            // References
            $table->foreignId('pharmacy_id')->constrained('pharmacies')->onDelete('cascade');
            $table->foreignId('dose_id')->constrained('doses')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Patient
            $table->foreignId('medicine_id')->constrained('medicines')->onDelete('cascade');
            
            // Stock information at time of alert
            $table->integer('current_stock');
            $table->decimal('daily_consumption_rate', 8, 2); // How many per day
            $table->integer('days_remaining')->nullable(); // Calculated field
            
            // Alert details
            $table->enum('threshold_level', ['low', 'critical'])->default('low');
            $table->enum('status', ['pending', 'acknowledged', 'resolved'])->default('pending');
            $table->timestamp('alert_date');
            
            // Tracking
            $table->timestamp('acknowledged_at')->nullable();
            $table->foreignId('acknowledged_by')->nullable()->constrained('users')->onDelete('set null'); // Pharmacist
            $table->timestamp('resolved_at')->nullable();
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Index for faster queries
            $table->index(['pharmacy_id', 'status']);
            $table->index(['dose_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('low_stock_alerts');
    }
};
