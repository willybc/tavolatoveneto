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
        Schema::create('about_heroes', function (Blueprint $table) {
            $table->id();
            $table->json('headline_line_one')->nullable();
            $table->json('headline_line_two')->nullable();
            $table->json('headline_line_three')->nullable();
            $table->json('body')->nullable();
            $table->string('image_path')->default('images/about/1920x1200_about_us_italian-crafted-european-oak-flooring.webp');
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_heroes');
    }
};
