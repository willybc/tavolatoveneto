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
        Schema::create('contact_pages', function (Blueprint $table) {
            $table->id();
            $table->json('meta_title')->nullable();
            $table->json('meta_description')->nullable();
            $table->json('image_alt')->nullable();
            $table->string('image_path')->default('images/contact/1600x500_contact_form_luxury-residential-flooring-miami.webp');
            $table->json('info_eyebrow')->nullable();
            $table->json('info_headline')->nullable();
            $table->json('info_paragraph_one')->nullable();
            $table->json('info_paragraph_two')->nullable();
            $table->json('info_email_label')->nullable();
            $table->json('form_eyebrow')->nullable();
            $table->json('form_full_name_label')->nullable();
            $table->json('form_full_name_placeholder')->nullable();
            $table->json('form_email_label')->nullable();
            $table->json('form_email_placeholder')->nullable();
            $table->json('form_company_label')->nullable();
            $table->json('form_company_placeholder')->nullable();
            $table->json('form_role_label')->nullable();
            $table->json('form_role_placeholder')->nullable();
            $table->json('form_profile_options')->nullable();
            $table->json('form_project_details_label')->nullable();
            $table->json('form_project_details_placeholder')->nullable();
            $table->json('form_submit_label')->nullable();
            $table->json('form_note')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_pages');
    }
};
