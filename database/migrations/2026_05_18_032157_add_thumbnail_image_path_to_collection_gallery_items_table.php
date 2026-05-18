<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collection_gallery_items', function (Blueprint $table) {
            $table->string('thumbnail_image_path')->nullable()->after('image_path');
        });
    }

    public function down(): void
    {
        Schema::table('collection_gallery_items', function (Blueprint $table) {
            $table->dropColumn('thumbnail_image_path');
        });
    }
};
