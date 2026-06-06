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
        Schema::table('restock_requests', function (Blueprint $table) {
            // Change status enum to include approved and rejected
            $table->enum('status', ['pending', 'approved', 'rejected', 'fulfilled'])
                  ->default('pending')
                  ->change();
            
            // Track who approved/rejected and when
            $table->foreignId('reviewed_by')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable()->after('notified_at');
            
            // Track if pharmacy was notified about approval/rejection
            $table->boolean('pharmacy_notified')->default(false)->after('reviewed_at');
            $table->timestamp('pharmacy_notified_at')->nullable()->after('pharmacy_notified');
            
            // Optional rejection reason or approval notes
            $table->text('review_notes')->nullable()->after('pharmacy_notified_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restock_requests', function (Blueprint $table) {
            $table->dropColumn(['reviewed_by', 'reviewed_at', 'pharmacy_notified', 'pharmacy_notified_at', 'review_notes']);
            
            // Revert status enum to original values
            $table->enum('status', ['pending', 'fulfilled'])->default('pending')->change();
        });
    }
};
