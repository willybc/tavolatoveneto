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
        Schema::table('trade_closing_links', function (Blueprint $table) {
            $table->foreignId('trade_closing_id')->nullable()->constrained()->cascadeOnDelete();
        });

        if (DB::table('trade_closings')->where('id', 1)->exists()) {
            DB::table('trade_closing_links')->update(['trade_closing_id' => 1]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trade_closing_links', function (Blueprint $table) {
            $table->dropConstrainedForeignId('trade_closing_id');
        });
    }
};
