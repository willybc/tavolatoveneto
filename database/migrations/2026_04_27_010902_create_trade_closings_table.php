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
        Schema::create('trade_closings', function (Blueprint $table) {
            $table->id();
            $table->json('eyebrow');
            $table->json('headline_line_one');
            $table->json('headline_line_two');
            $table->json('headline_prefix');
            $table->json('headline_emphasis');
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trade_closings');
    }
};
