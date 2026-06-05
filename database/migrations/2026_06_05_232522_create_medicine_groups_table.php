<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_groups', function (Blueprint $table) {
            $table->id();
            // Since doctor = pharmacist, we reference the users table (assuming providers are in the users table or have a role)
            $table->foreignId('provider_id')->constrained('users')->onDelete('cascade'); 
            $table->string('name'); // e.g., "Hypertension Morning Plan"
            $table->enum('type', ['prescription', 'bundle'])->default('prescription');
            $table->boolean('is_reusable')->default(false); // true for pharma recurring packages
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_groups');
    }
};