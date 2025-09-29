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
        Schema::table('users', function (Blueprint $table) {
        $table->renameColumn('name', 'employee_code');

            // Ensure employee_code matches type in employees table
            $table->string('employee_code')->change();

            // Add foreign key constraint
            $table->foreign('employee_code')
                  ->references('employee_code')
                  ->on('employees')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop foreign key first
            $table->dropForeign(['employee_code']);

            // Rename back
            $table->renameColumn('employee_code', 'name');
        });
    }
};
