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
    Schema::create('user_linkages', function (Blueprint $table) {

        $table->id();

        // master user (manager/doctor/admin)
        $table->foreignId('master_id')
              ->constrained('users')
              ->onDelete('cascade');

        // slave user (patient/staff/managed user)
        $table->foreignId('slave_id')
              ->constrained('users')
              ->onDelete('cascade');

        // relationship type
        $table->string('relation_type')->nullable();
        // example: doctor-patient, admin-user

        // active or not
        $table->boolean('is_active')->default(true);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_linkage');
    }
};