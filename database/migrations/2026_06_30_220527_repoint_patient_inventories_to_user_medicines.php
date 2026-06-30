<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patient_inventories', function (Blueprint $table) {
            // Drop the old FK pointing at the catalog `medicines` table
            $table->dropForeign(['medicine_id']);
        });

        Schema::table('patient_inventories', function (Blueprint $table) {
            // Re-point to user_medicines (the patient's personal tracked medicine)
            $table->foreign('medicine_id')
                ->references('id')
                ->on('user_medicines')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('patient_inventories', function (Blueprint $table) {
            $table->dropForeign(['medicine_id']);
        });

        Schema::table('patient_inventories', function (Blueprint $table) {
            $table->foreign('medicine_id')
                ->references('id')
                ->on('medicines')
                ->cascadeOnDelete();
        });
    }
};