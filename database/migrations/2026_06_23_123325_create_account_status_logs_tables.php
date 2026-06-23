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
        Schema::create('account_status_logs_tables', function (Blueprint $table) {
            
               $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();        // affected user
    $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete(); // admin
    $table->string('from_status')->nullable();
    $table->string('to_status');
    $table->text('reason')->nullable();
    $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_status_logs_tables');
    }
};