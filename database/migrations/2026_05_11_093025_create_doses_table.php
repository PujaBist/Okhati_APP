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
    Schema::create('doses', function (Blueprint $table) {

        $table->id();

        // Relation with users table
        $table->foreignId('user_id')->constrained()->onDelete('cascade');

        // Relation with medicines table
        $table->foreignId('medicine_id')->constrained()->onDelete('cascade');

        // Frequency of taking medicine
        $table->enum('frequency', [
            'hourly',
            'daily',
            'weekly',
             '15_days',
            'monthly',
            'custom'
        ]);

        // Remaining stock
        $table->integer('stock')->default(0);

        // Reminder ON/OFF
        $table->boolean('reminder')->default(true);

        // Start date and time
        $table->dateTime('start_datetime');

        // Strict mode (must take on exact time)
        $table->boolean('strict_mode')->default(false);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doses');
    }
};