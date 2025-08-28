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
        Schema::create('attendance_settings', function (Blueprint $table) {
             $table->id();
    $table->time('morning_entry')->default('07:45:00');
    $table->time('afternoon_entry')->default('14:30:00');
    $table->integer('grace_minutes')->default(15);
    $table->json('exception_days')->nullable(); // e.g., {'friday_morning': true, 'saturday_afternoon': true}
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_settings');
    }
};
