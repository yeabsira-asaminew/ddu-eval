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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('recipient_id');   // employee/user
            $table->unsignedBigInteger('sender_id')->nullable();
            $table->string('type', 50);
            $table->string('title');
            $table->text('message');
            $table->string('url')->nullable();
            $table->enum('status', ['unread', 'read'])->default('unread');
            $table->timestamps();
            $table->timestamp('read_at')->nullable();

            $table->foreign('recipient_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('sender_id')->references('id')->on('employees')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
