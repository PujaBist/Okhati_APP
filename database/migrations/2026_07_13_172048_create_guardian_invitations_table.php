<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // CA-22: OTP invitations table
        Schema::create('guardian_invitations', function (Blueprint $table) {
            $table->id();

            // The patient who generated the OTP
            $table->foreignId('dependent_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Type: guardian (CA-22) or provider (CA-28)
            $table->enum('type', ['guardian', 'provider'])->default('guardian');

            // 6-digit OTP
            $table->string('otp', 6);

            // Time-based — expires after 20 minutes
            $table->timestamp('expires_at');

            // Filled when accepted
            $table->foreignId('accepted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('status', ['pending', 'accepted', 'expired'])->default('pending');

            $table->timestamps();
        });

        // CA-22: guardian <-> dependent pivot (skip if already exists)
        if (! Schema::hasTable('user_dependents')) {
            Schema::create('user_dependents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('guardian_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('dependent_id')->constrained('users')->cascadeOnDelete();
                $table->string('relationship')->nullable();
                $table->timestamps();
                $table->unique(['guardian_id', 'dependent_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('guardian_invitations');
        Schema::dropIfExists('user_dependents');
    }
};