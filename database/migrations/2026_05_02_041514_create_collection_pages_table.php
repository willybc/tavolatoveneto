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
        Schema::create('collection_pages', function (Blueprint $table) {
            $table->id();
            $table->json('meta_title')->nullable();
            $table->json('meta_description')->nullable();
            $table->json('image_alt')->nullable();
            $table->string('hero_image_path')->default('images/collections/1800x2400_collection_luxury-wood-flooring-collections.webp');
            $table->json('hero_title')->nullable();
            $table->json('hero_body')->nullable();
            $table->json('story_headline')->nullable();
            $table->json('story_paragraph_one')->nullable();
            $table->json('story_paragraph_two')->nullable();
            $table->json('collections_eyebrow')->nullable();
            $table->json('collections_cta_label')->nullable();
            $table->string('collections_cta_url')->default('#contact');
            $table->json('finish_eyebrow')->nullable();
            $table->json('finish_headline_first')->nullable();
            $table->json('finish_headline_emphasis')->nullable();
            $table->json('finish_headline_rest')->nullable();
            $table->json('finish_body')->nullable();
            $table->json('finish_cta_label')->nullable();
            $table->string('finish_cta_url')->default('#contact');
            $table->json('specifications_eyebrow')->nullable();
            $table->json('specifications')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collection_pages');
    }
};
