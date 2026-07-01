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
        Schema::create('remainder_snoozes', function (Blueprint $table) {
            $table->id();

            
            $table->foreignId('reminder_id')
                ->constrained('reminders')
                ->cascadeOnDelete();
 
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
 
            // when the snooze was triggered and when it should re-alert
            $table->timestamp('snoozed_at');
            $table->timestamp('snooze_until');
            $table->unsignedTinyInteger('duration_minutes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('remainder_snoozes');
    }
};