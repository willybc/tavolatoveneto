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
        Schema::create('trade_accesses', function (Blueprint $table) {
            $table->id();
            $table->json('eyebrow');
            $table->json('headline_prefix');
            $table->json('headline_emphasis');
            $table->json('headline_suffix');
            $table->json('paragraph_one');
            $table->json('paragraph_two');
            $table->json('offer_eyebrow');
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trade_accesses');
    }
};
