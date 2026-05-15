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
        if (! Schema::hasColumn('home_finishes', 'process_headline')) {
            Schema::table('home_finishes', function (Blueprint $table) {
                $table->json('process_headline')->nullable()->after('body');
            });
        }

        if (! Schema::hasColumn('home_finishes', 'process_body')) {
            Schema::table('home_finishes', function (Blueprint $table) {
                $table->json('process_body')->nullable()->after('process_headline');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = collect(['process_body', 'process_headline'])
            ->filter(fn (string $column): bool => Schema::hasColumn('home_finishes', $column));

        if ($columns->isNotEmpty()) {
            Schema::table('home_finishes', function (Blueprint $table) use ($columns): void {
                $table->dropColumn($columns->all());
            });
        }
    }
};
