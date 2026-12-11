<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['programme_id']);
            $table->dropColumn('programme_id');
        });

        Schema::create('course_programme', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('programme_id')->constrained('programmes')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['course_id', 'programme_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_programme');

        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('programme_id')->constrained('programmes')->cascadeOnDelete()->after('code');
        });
    }
};
