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
        Schema::create('dispatch_logs', function (Blueprint $table) {
            $table->id();
            
            // 🔗 Links to your dispatches and users tables
            $table->foreignId('dispatch_id')->constrained()->onDelete('cascade');
            $table->foreignId('performed_by')->nullable()->constrained('users')->onDelete('set null');
            
            // 📋 Logging metric components
            $table->string('action'); // e.g., 'otp_failed', 'otp_verified'
            $table->text('description');
            $table->json('metadata')->nullable(); // Holds your failed attempts, IP address, etc.
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function downgrade(): void
    {
        Schema::dropIfExists('dispatch_logs');
    }
};