<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // 1. Drop the old unique constraint first (it depends on the old status values)
        Schema::table('restock_requests', function (Blueprint $table) {
            $table->dropUnique('unique_pending_restock');
        });

        // 2. Modify the column to include new statuses
        // Note: For MySQL, you must list all desired values
        DB::statement("ALTER TABLE restock_requests MODIFY COLUMN status ENUM('pending', 'accepted', 'approved', 'rejected', 'fulfilled') DEFAULT 'pending'");

        // 3. Re-add the unique constraint
        Schema::table('restock_requests', function (Blueprint $table) {
            $table->unique(['pharmacy_id', 'user_id', 'status'], 'unique_pending_restock');
        });
    }

    public function down(): void
    {
        // Revert back to original state if needed
        DB::statement("ALTER TABLE restock_requests MODIFY COLUMN status ENUM('pending', 'fulfilled') DEFAULT 'pending'");
    }
};