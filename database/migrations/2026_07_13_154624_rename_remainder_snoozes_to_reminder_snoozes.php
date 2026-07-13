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
    Schema::rename('remainder_snoozes', 'reminder_snoozes');
}

public function down(): void
{
    Schema::rename('reminder_snoozes', 'remainder_snoozes');
}
};