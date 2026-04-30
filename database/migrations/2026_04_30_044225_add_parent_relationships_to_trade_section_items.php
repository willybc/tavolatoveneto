<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('trade_story_paragraphs', function (Blueprint $table) {
            $table->foreignId('trade_story_id')->nullable()->constrained()->cascadeOnDelete();
        });

        Schema::table('trade_system_items', function (Blueprint $table) {
            $table->foreignId('trade_system_id')->nullable()->constrained()->cascadeOnDelete();
        });

        Schema::table('trade_how_it_works_items', function (Blueprint $table) {
            $table->foreignId('trade_how_it_works_id')->nullable()->constrained()->cascadeOnDelete();
        });

        if (DB::table('trade_stories')->where('id', 1)->exists()) {
            DB::table('trade_story_paragraphs')->update(['trade_story_id' => 1]);
        }

        if (DB::table('trade_systems')->where('id', 1)->exists()) {
            DB::table('trade_system_items')->update(['trade_system_id' => 1]);
        }

        if (DB::table('trade_how_it_works')->where('id', 1)->exists()) {
            DB::table('trade_how_it_works_items')->update(['trade_how_it_works_id' => 1]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trade_how_it_works_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('trade_how_it_works_id');
        });

        Schema::table('trade_system_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('trade_system_id');
        });

        Schema::table('trade_story_paragraphs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('trade_story_id');
        });
    }
};
