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
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('user_medicine_id')
                ->constrained('user_medicines')
                ->cascadeOnDelete();
 
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
 
            // CA-10: the scheduled time e.g. 08:00, 14:00, 21:00
            $table->time('remind_at');
 
            $table->boolean('is_active')->default(true);
 
            // CA-14: snooze duration options (5, 10, 15 minutes)
            $table->unsignedTinyInteger('snooze_duration')->default(10);
 
            // CA-11: track last notification sent to avoid duplicates
            $table->timestamp('last_notified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};