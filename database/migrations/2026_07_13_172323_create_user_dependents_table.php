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
        Schema::create('user_dependents', function (Blueprint $table) {
            $table->id();

            // Guardian user
            $table->foreignId('guardian_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Dependent (patient) user
            $table->foreignId('dependent_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Relationship (optional)
            $table->string('relationship')->nullable();
            // Examples: parent, child, spouse, sibling, caregiver

            $table->timestamps();

            // Prevent duplicate guardian-dependent relationships
            $table->unique(['guardian_id', 'dependent_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_dependents');
    }
};