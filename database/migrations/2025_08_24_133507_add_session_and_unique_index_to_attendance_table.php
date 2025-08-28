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
        Schema::table('attendance', function (Blueprint $table) {
             $table->enum('session', ['morning','afternoon'])->default('morning')->after('date');
            $table->index(['employee_code', 'date', 'session']);
            $table->unique(['employee_code', 'date', 'session'], 'attendance_unique_emp_date_session');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
             $table->dropUnique('attendance_unique_emp_date_session');
            $table->dropIndex(['employee_code', 'date', 'session']);
            $table->dropColumn('session');
        });
    }
};
