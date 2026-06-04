<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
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
    Schema::table('pharmacists', function (Blueprint $table) {

        if (Schema::hasColumn('pharmacists', 'user_id')) {
            $table->dropColumn('user_id');
        }

    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pharmacists', function (Blueprint $table) {
             $table->foreign('user_id')->references('id')->on('users');
        });
    }

};