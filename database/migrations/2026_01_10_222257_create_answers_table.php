<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('response_id')->constrained()->onDelete('cascade');
            $table->foreignId('question_id')->constrained()->onDelete('cascade');
            $table->text('answer_text')->nullable();
            $table->foreignId('option_id')->nullable()->constrained()->onDelete('cascade');
            $table->boolean('is_other')->default(false);
            $table->text('other_text')->nullable();
            $table->timestamps();
            
            $table->index(['response_id', 'question_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('answers');
    }
};