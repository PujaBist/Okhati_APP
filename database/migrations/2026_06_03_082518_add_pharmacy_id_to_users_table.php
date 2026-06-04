<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add pharmacy_id column
            $table->foreignId('pharmacy_id')->nullable()->after('phone')
                  ->constrained('pharmacies')->onDelete('set null');
            
            // Add index for faster lookups
            $table->index('pharmacy_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['pharmacy_id']);
            $table->dropIndex(['pharmacy_id']);
            $table->dropColumn('pharmacy_id');
        });
    }
};