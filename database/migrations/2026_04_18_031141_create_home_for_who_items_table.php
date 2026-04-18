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
        Schema::create('home_for_who_items', function (Blueprint $table) {
            $table->id();
            $table->string('display_number', 10);
            $table->json('title');
            $table->json('body');
            $table->json('bullets');
            $table->json('cta_label');
            $table->string('cta_url')->default('#trade');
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
        Schema::dropIfExists('home_for_who_items');
    }
};
