<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('course_code');
            $table->string('course_title');
            $table->string('semester');
            $table->string('session');
            $table->integer('score');
            $table->string('grade');
            $table->string('status')->default('passed');
            $table->timestamps();

            $table->unique(['student_id', 'course_code', 'semester', 'session']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};
