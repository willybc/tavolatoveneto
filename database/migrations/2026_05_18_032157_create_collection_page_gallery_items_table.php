<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collection_page_gallery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collection_page_id')->constrained('collection_pages')->cascadeOnDelete();
            $table->string('image_path');
            $table->string('thumbnail_image_path');
            $table->json('alt_text')->nullable();
            $table->unsignedInteger('sort_order')->default(10);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_page_gallery_items');
    }
};
