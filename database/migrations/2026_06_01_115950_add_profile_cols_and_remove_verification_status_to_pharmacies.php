<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pharmacies', function (Blueprint $table) {
            $table->boolean('profile_completed')->default(false)->after('documents_path');
            $table->boolean('is_approved')->default(false)->after('profile_completed');
        });

        // Optional: back-fill from verification_status if you have data
        DB::statement("
            UPDATE pharmacies
            SET
                profile_completed = TRUE,
                is_approved = CASE WHEN verification_status = 'approved' THEN TRUE ELSE FALSE END
            WHERE verification_status IS NOT NULL
        ");

        Schema::table('pharmacies', function (Blueprint $table) {
            $table->dropColumn('verification_status');
        });
    }

    public function down(): void
    {
        Schema::table('pharmacies', function (Blueprint $table) {
            $table->string('verification_status')->nullable()->after('documents_path');
        });

        DB::statement("
            UPDATE pharmacies
            SET verification_status = CASE
                WHEN is_approved = TRUE THEN 'approved'
                WHEN profile_completed = TRUE THEN 'pending'
                ELSE 'incomplete'
            END
        ");

        Schema::table('pharmacies', function (Blueprint $table) {
            $table->dropColumn(['profile_completed', 'is_approved']);
        });
    }
};