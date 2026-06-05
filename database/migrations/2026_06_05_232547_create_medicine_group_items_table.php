<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_group_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_group_id')->constrained()->onDelete('cascade');
            $table->foreignId('medicine_id')->constrained()->onDelete('cascade');
            $table->string('dosage'); // e.g., "1 tablet", "5ml"
            $table->string('schedule'); // e.g., "Twice a day before meals"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_group_items');
    }
};