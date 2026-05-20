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
        Schema::table('collection_pages', function (Blueprint $table) {
            $table->json('faq_heading')->nullable()->after('specifications_eyebrow');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('collection_pages', function (Blueprint $table) {
            $table->dropColumn('faq_heading');
        });
    }
};
