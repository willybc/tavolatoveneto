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
        Schema::create('home_trade_accesses', function (Blueprint $table) {
            $table->id();
            $table->json('eyebrow');
            $table->json('headline_prefix');
            $table->json('headline_emphasis');
            $table->json('headline_suffix');
            $table->json('body');
            $table->json('items');
            $table->json('cta_label');
            $table->string('cta_url')->default('#contact');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_trade_accesses');
    }
};
