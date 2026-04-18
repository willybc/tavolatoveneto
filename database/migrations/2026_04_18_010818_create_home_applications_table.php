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
        Schema::create('home_applications', function (Blueprint $table) {
            $table->id();
            $table->json('eyebrow')->nullable();
            $table->json('cta_label')->nullable();
            $table->string('cta_url')->default('#trade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_applications');
    }
};
