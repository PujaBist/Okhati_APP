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
        Schema::table('patient_inventories', function (Blueprint $table) {
            // Add alert tracking fields
            $table->decimal('daily_consumption_rate', 8, 2)->default(1.00)->after('low_stock_threshold');
            $table->integer('days_remaining')->nullable()->after('daily_consumption_rate');
            $table->enum('alert_status', ['normal', 'low', 'critical'])->default('normal')->after('days_remaining');
            $table->timestamp('last_alert_sent')->nullable()->after('alert_status');
            $table->timestamp('alert_acknowledged_at')->nullable()->after('last_alert_sent');
            $table->foreignId('acknowledged_by')->nullable()->constrained('users')->onDelete('set null')->after('alert_acknowledged_at');
            
            // Add frequency field to calculate consumption
            $table->enum('frequency', ['hourly', 'daily', 'weekly', '15_days', 'monthly', 'custom'])
                ->default('daily')
                ->after('medicine_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patient_inventories', function (Blueprint $table) {
            $table->dropForeign(['acknowledged_by']);
            $table->dropColumn([
                'daily_consumption_rate',
                'days_remaining',
                'alert_status',
                'last_alert_sent',
                'alert_acknowledged_at',
                'acknowledged_by',
                'frequency',
            ]);
        });
    }
};
