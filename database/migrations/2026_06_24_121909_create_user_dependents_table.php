<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Join table: records which user (guardian) manages which other
        // user (dependent), plus how they're related. Self-referencing —
        // both columns point at the users table.
        Schema::create('user_dependents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guardian_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('dependent_id')->constrained('users')->cascadeOnDelete();
            $table->string('relationship')->nullable(); // e.g. child, parent, spouse
            $table->timestamps();

            // A given guardian can't link the same dependent twice.
            $table->unique(['guardian_id', 'dependent_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_dependents');
    }
};