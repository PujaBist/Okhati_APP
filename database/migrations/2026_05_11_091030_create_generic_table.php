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
        Schema::create('generics', function (Blueprint $table) {
    $table->id();

    $table->string('name');

    $table->text('uses')->nullable();
    $table->text('benefits')->nullable();
    $table->text('side_effects')->nullable();

    $table->boolean('habit_forming')->default(false);

    $table->string('dosage_form')->nullable();

    $table->text('how_it_works')->nullable();

    $table->string('image')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generic');
    }
};