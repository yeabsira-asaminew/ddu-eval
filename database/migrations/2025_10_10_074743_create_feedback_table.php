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
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code');
            $table->string('reviewer');
            $table->string('phone', 20);
            $table->text('feedback');
            $table->tinyInteger('rate')->unsigned()->comment('1–5 rating');
            $table->timestamps();

            $table->foreign('employee_code')->references('employee_code')->on('employees')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};
