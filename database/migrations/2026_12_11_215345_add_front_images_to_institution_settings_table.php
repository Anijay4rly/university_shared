<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institution_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('institution_settings', 'front_images')) {
                $table->json('front_images')->nullable()->after('hero_image_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('institution_settings', function (Blueprint $table) {
            if (Schema::hasColumn('institution_settings', 'front_images')) {
                $table->dropColumn('front_images');
            }
        });
    }
};