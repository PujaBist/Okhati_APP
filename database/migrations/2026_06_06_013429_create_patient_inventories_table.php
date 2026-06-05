<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function run(): void
    {
        Schema::create('patient_inventories', function (Blueprint $table) {
            $table->id();
            
            // Explicitly links this inventory row to a specific pharmacy profile
            $table->foreignId('pharmacy_id')->constrained('pharmacies')->onDelete('cascade');
            
            // Links to the patient user
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Links to the medicine stock
            $table->foreignId('medicine_id')->constrained('medicines')->onDelete('cascade');
            
            // Stock levels
            $table->integer('current_stock')->default(0);
            $table->integer('low_stock_threshold')->default(5);
            
            $table->timestamps();

            // Safety guard: Prevents duplicate rows for the same patient + medicine combo inside the same pharmacy
            $table->unique(['pharmacy_id', 'user_id', 'medicine_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_inventories');
    }
};