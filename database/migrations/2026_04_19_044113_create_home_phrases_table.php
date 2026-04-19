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
        Schema::create('home_phrases', function (Blueprint $table) {
            $table->id();
            $table->string('placement', 30)->unique();
            $table->json('eyebrow')->nullable();
            $table->json('start_text')->nullable();
            $table->json('highlight_text')->nullable();
            $table->json('end_text')->nullable();
            $table->json('headline_first')->nullable();
            $table->json('headline_second')->nullable();
            $table->json('headline_third_prefix')->nullable();
            $table->json('note_first')->nullable();
            $table->json('note_second')->nullable();
            $table->json('note_third')->nullable();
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
        Schema::dropIfExists('home_phrases');
    }
};
