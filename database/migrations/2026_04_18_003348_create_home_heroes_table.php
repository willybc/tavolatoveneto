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
        Schema::create('home_heroes', function (Blueprint $table) {
            $table->id();
            $table->json('eyebrow')->nullable();
            $table->json('headline_prefix')->nullable();
            $table->json('headline_emphasis')->nullable();
            $table->json('headline_suffix')->nullable();
            $table->json('body')->nullable();
            $table->json('cta_label')->nullable();
            $table->string('cta_url')->default('#trade');
            $table->string('image_path')->default('images/home/1920x1200_home_naturally-dried-wood-flooring-naples.webp');
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_heroes');
    }
};
