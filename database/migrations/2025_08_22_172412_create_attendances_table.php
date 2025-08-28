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
        Schema::create('attendances', function (Blueprint $table) {
             $table->id();
        $table->string('employee_code');
        $table->date('date');
        $table->timestamp('time_in')->nullable();
        $table->timestamp('time_out')->nullable();
        $table->enum('status', ['present', 'absent', 'late', 'on leave'])->default('present');
        $table->timestamps();
        
        $table->foreign('employee_code')->references('employee_code')->on('employees');
        $table->unique(['employee_code', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
