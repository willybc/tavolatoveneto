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
        Schema::create('home_finishes', function (Blueprint $table) {
            $table->id();
            $table->json('eyebrow');
            $table->json('headline_first');
            $table->json('headline_emphasis');
            $table->json('headline_rest');
            $table->json('body');
            $table->json('features');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_finishes');
    }
};
