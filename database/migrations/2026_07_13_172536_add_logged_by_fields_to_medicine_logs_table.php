<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medicine_logs', function (Blueprint $table) {
            // CA-26: Track who logged the action (self or guardian)
            $table->foreignId('logged_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->after('skip_reason');

            $table->enum('logged_by_role', ['self', 'guardian'])
                ->default('self')
                ->after('logged_by');
        });
    }

    public function down(): void
    {
        Schema::table('medicine_logs', function (Blueprint $table) {
            $table->dropForeign(['logged_by']);
            $table->dropColumn(['logged_by', 'logged_by_role']);
        });
    }
};