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
    Schema::table('pharmacies', function (Blueprint $table) {
        // Operating status — separate from is_approved (onboarding).
        // active = normal, suspended = temporary block, revoked = permanent.
        $table->string('status')->default('active')->after('is_approved');

        // Audit trail for the suspend/revoke action.
        $table->text('suspension_reason')->nullable()->after('status');
        $table->foreignId('suspended_by')->nullable()->after('suspension_reason')
            ->constrained('users')->nullOnDelete();
        $table->timestamp('suspended_at')->nullable()->after('suspended_by');
    });
}

public function down(): void
{
    Schema::table('pharmacies', function (Blueprint $table) {
        $table->dropConstrainedForeignId('suspended_by');
        $table->dropColumn(['status', 'suspension_reason', 'suspended_at']);
    });
}
};