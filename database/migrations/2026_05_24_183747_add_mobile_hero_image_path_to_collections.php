<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collections', function (Blueprint $table) {
            $table->string('mobile_hero_image_path')->nullable()->after('hero_image_path');
        });

        Schema::table('collection_pages', function (Blueprint $table) {
            $table->string('mobile_hero_image_path')->nullable()->after('hero_image_path');
        });
    }

    public function down(): void
    {
        Schema::table('collections', function (Blueprint $table) {
            $table->dropColumn('mobile_hero_image_path');
        });

        Schema::table('collection_pages', function (Blueprint $table) {
            $table->dropColumn('mobile_hero_image_path');
        });
    }
};
