<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('restock_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pharmacy_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Remove this line if a restock request isn't tied to one specific medicine
            $table->foreignId('medicine_id')->nullable()->constrained()->nullOnDelete();

            $table->unsignedInteger('quantity')->default(1);

            $table->enum('status', ['pending', 'accepted', 'approved', 'rejected', 'fulfilled'])
                  ->default('pending');

            $table->timestamps();

            // One OPEN restock request per pharmacy + user.
            // pending_key is NULL the moment status leaves 'pending', and MySQL
            // allows unlimited NULLs in a unique index — so rejected/fulfilled
            // history is never blocked, only a second *pending* row is.
            $table->string('pending_key')->nullable()->storedAs(
                "CASE WHEN status = 'pending' THEN CONCAT(pharmacy_id, '-', user_id) END"
            );
            $table->unique('pending_key', 'unique_pending_restock');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restock_requests');
    }
};