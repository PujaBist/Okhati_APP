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
       Schema::create('medicines', function (Blueprint $table) {
    $table->id();

    // Medicine identity
    $table->string('name'); // brand name
    $table->string('generic_name')->nullable();
    $table->string('classification')->nullable(); // antibiotic, painkiller

    // Manufacturer info
    $table->string('manufacturer')->nullable();

    // Pharmacy info
    $table->decimal('price', 10, 2)->nullable();
    $table->integer('stock')->default(0);

    // Safety tracking
    $table->date('expiry_date')->nullable();
    $table->string('batch_no')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};