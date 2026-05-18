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
        Schema::create('trade_heroes', function (Blueprint $table) {
            $table->id();
            $table->json('eyebrow')->nullable();
            $table->json('headline_line_one')->nullable();
            $table->json('headline_line_two')->nullable();
            $table->json('headline_line_three')->nullable();
            $table->json('headline_line_four')->nullable();
            $table->json('body')->nullable();
            $table->string('image_path')->default('images/trade/1920x1200_trade_architectural-wood-surfaces-florida.webp');
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trade_heroes');
    }
};
