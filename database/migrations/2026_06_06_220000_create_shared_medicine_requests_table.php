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
        Schema::create('shared_medicine_requests', function (Blueprint $table) {
            $table->id();
            
            // Who is sharing (pharmacy)
            $table->foreignId('pharmacy_id')->constrained('pharmacies')->onDelete('cascade');
            $table->foreignId('shared_by')->constrained('users')->onDelete('cascade'); // Pharmacist
            
            // Who is receiving (patient/user)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // What is being shared
            $table->enum('shareable_type', ['medicine', 'group']); // Single medicine or group
            $table->unsignedBigInteger('shareable_id'); // medicine_id or medicine_group_id
            
            // Status tracking
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->timestamp('shared_at');
            $table->timestamp('responded_at')->nullable();
            $table->text('patient_message')->nullable(); // Optional message from patient
            
            // Notification tracking
            $table->boolean('pharmacy_notified')->default(false);
            $table->timestamp('pharmacy_notified_at')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['pharmacy_id', 'status']);
            $table->index(['user_id', 'status']);
            $table->index(['shareable_type', 'shareable_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shared_medicine_requests');
    }
};
