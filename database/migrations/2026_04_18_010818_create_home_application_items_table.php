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
        Schema::create('home_application_items', function (Blueprint $table) {
            $table->id();
            $table->json('eyebrow')->nullable();
            $table->json('title')->nullable();
            $table->json('body')->nullable();
            $table->string('image_path');
            $table->string('alignment')->default('left');
            $table->string('content_offset')->nullable();
            $table->string('image_position')->default('object-[50%_55%]');
            $table->string('overlay_variant')->default('soft');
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
        Schema::dropIfExists('home_application_items');
    }
};
