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
        Schema::create('collections', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('title')->nullable();
            $table->json('description')->nullable();
            $table->string('image_path');
            $table->string('layout_variant')->default('standard');
            $table->json('detail_eyebrow')->nullable();
            $table->json('detail_headline')->nullable();
            $table->json('detail_body')->nullable();
            $table->json('detail_cta_label')->nullable();
            $table->string('detail_cta_url')->default('#contact');
            $table->json('finishes_headline')->nullable();
            $table->json('finishes_body')->nullable();
            $table->string('quote_image_path')->nullable();
            $table->json('quote_text')->nullable();
            $table->json('quote_context')->nullable();
            $table->json('quote_details')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collections');
    }
};
