<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('header_links')) {
            return;
        }

        DB::table('header_links')
            ->where('position', 'left')
            ->where('sort_order', 20)
            ->where('url', '#applications')
            ->update([
                'label' => json_encode([
                    'en' => 'About Us',
                    'it' => 'Chi siamo',
                    'ru' => 'О нас',
                ], JSON_THROW_ON_ERROR),
                'url' => '#about-us',
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('header_links')) {
            return;
        }

        DB::table('header_links')
            ->where('position', 'left')
            ->where('sort_order', 20)
            ->where('url', '#about-us')
            ->update([
                'label' => json_encode([
                    'en' => 'Applications',
                    'it' => 'Applicazioni',
                    'ru' => 'Применения',
                ], JSON_THROW_ON_ERROR),
                'url' => '#applications',
            ]);
    }
};
