<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacies', function (Blueprint $table) {
            $table->id();
            $table->string('pharmacy_name');
            $table->string('owner_name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('password');
            $table->text('address');
            $table->string('province');
            $table->string('district');
            $table->string('municipality');
            $table->integer('ward_number');
            
            // Verification fields
            $table->string('drug_license_number')->unique();
            $table->string('pharmacist_registration_number');
            $table->string('pan_vat_number');
            $table->enum('pharmacy_type', ['retail', 'wholesale', 'hospital'])->default('retail');
            
            // Verification status
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            
            // Documents (JSON storage)
            $table->json('documents_path');
            
            // Admin approval fields
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('email');
            $table->index('drug_license_number');
            $table->index('verification_status');
            $table->index('district');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacies');
    }
};