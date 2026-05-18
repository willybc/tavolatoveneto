<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->boolean('inquiry_mail_enabled')
                ->default(false)
                ->after('contact_email');
            $table->string('inquiry_mail_to')
                ->nullable()
                ->after('inquiry_mail_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['inquiry_mail_enabled', 'inquiry_mail_to']);
        });
    }
};
