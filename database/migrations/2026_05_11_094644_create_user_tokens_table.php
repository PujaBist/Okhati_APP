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
Schema::create('usertokens', function (Blueprint $table) {

    $table->id();

    // user relation
    $table->foreignId('user_id')
          ->constrained()
          ->onDelete('cascade');

    // token value
    $table->string('token')->unique();

    // purpose of token (login, otp, reset)
    $table->string('type')->nullable();

    // expiry time
    $table->dateTime('expires_at')->nullable();

    // whether token is already used
    $table->boolean('is_used')->default(false);

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_tokens');
    }
};