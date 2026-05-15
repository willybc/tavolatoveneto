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
        if (! Schema::hasColumn('collections', 'hero_image_path')) {
            Schema::table('collections', function (Blueprint $table) {
                $table->string('hero_image_path')->nullable()->after('image_path');
            });
        }

        if (! Schema::hasColumn('collections', 'hero_image_alt')) {
            Schema::table('collections', function (Blueprint $table) {
                $table->json('hero_image_alt')->nullable()->after('hero_image_path');
            });
        }

        if (! Schema::hasColumn('collections', 'show_on_home')) {
            Schema::table('collections', function (Blueprint $table) {
                $table->boolean('show_on_home')->default(false)->index()->after('sort_order');
            });
        }

        if (! Schema::hasColumn('collections', 'home_sort_order')) {
            Schema::table('collections', function (Blueprint $table) {
                $table->unsignedSmallInteger('home_sort_order')->nullable()->index()->after('show_on_home');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = collect([
            'home_sort_order',
            'show_on_home',
            'hero_image_alt',
            'hero_image_path',
        ])->filter(fn (string $column): bool => Schema::hasColumn('collections', $column));

        if ($columns->isNotEmpty()) {
            Schema::table('collections', function (Blueprint $table) use ($columns): void {
                $table->dropColumn($columns->all());
            });
        }
    }
};
