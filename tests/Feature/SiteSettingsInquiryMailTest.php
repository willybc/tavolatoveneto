<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SiteSettingsInquiryMailTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_site_settings_can_determine_when_inquiry_notifications_are_enabled(): void
    {
        $settings = SiteSetting::query()->create([
            'seo_title' => ['en' => 'Tavolato Veneto'],
            'seo_description' => ['en' => 'Description'],
            'inquiry_mail_enabled' => true,
            'inquiry_mail_to' => 'sales@example.com',
        ]);

        $this->assertTrue($settings->shouldSendInquiryNotifications());
    }

    public function test_site_settings_require_a_valid_email_to_activate_inquiry_notifications(): void
    {
        $settings = SiteSetting::query()->create([
            'seo_title' => ['en' => 'Tavolato Veneto'],
            'seo_description' => ['en' => 'Description'],
            'inquiry_mail_enabled' => true,
            'inquiry_mail_to' => 'invalid-email',
        ]);

        $this->assertFalse($settings->shouldSendInquiryNotifications());
    }
}
