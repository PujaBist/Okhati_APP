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
        Schema::create('guardian_invitations', function (Blueprint $table) {
            $table->id();

            // Patient (dependent) who generated the OTP
            $table->foreignId('dependent_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // 6-digit OTP
            $table->string('otp', 6);

            // OTP expiration time (20 minutes)
            $table->timestamp('expires_at');

            // Guardian who accepted the invitation
            $table->foreignId('guardian_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Invitation status
            $table->enum('status', ['pending', 'accepted', 'expired'])
                ->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guardian_invitations');
    }
};