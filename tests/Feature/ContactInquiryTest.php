<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryReceived;
use App\Models\ContactInquiry;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactInquiryTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_contact_form_stores_an_inquiry(): void
    {
        Mail::fake();

        $response = $this->withSession([
            'contact_submission_token' => 'token-123',
        ])->post(route('contact.store'), [
            'name' => 'Studio Verde',
            'email' => 'studio@example.com',
            'company' => 'Studio Verde',
            'role' => 'Architect / Designer',
            'project_details' => 'We are sourcing flooring for a boutique hotel.',
            'submission_token' => 'token-123',
        ]);

        $response
            ->assertRedirect()
            ->assertSessionHas('contact_status');

        $this->assertDatabaseHas(ContactInquiry::class, [
            'name' => 'Studio Verde',
            'email' => 'studio@example.com',
            'company' => 'Studio Verde',
            'role' => 'Architect / Designer',
            'project_details' => 'We are sourcing flooring for a boutique hotel.',
            'locale' => 'en',
        ]);

        Mail::assertNothingSent();
    }

    public function test_contact_form_sends_email_when_enabled(): void
    {
        Mail::fake();

        SiteSetting::query()->create([
            'seo_title' => ['en' => 'Tavolato Veneto'],
            'seo_description' => ['en' => 'Description'],
            'inquiry_mail_enabled' => true,
            'inquiry_mail_to' => 'sales@example.com',
        ]);

        $this->withSession([
            'contact_submission_token' => 'token-123',
        ])->post(route('contact.store'), [
            'name' => 'Studio Verde',
            'email' => 'studio@example.com',
            'company' => 'Studio Verde',
            'role' => 'Architect / Designer',
            'project_details' => 'We are sourcing flooring for a boutique hotel.',
            'submission_token' => 'token-123',
        ]);

        Mail::assertSent(
            ContactInquiryReceived::class,
            fn (ContactInquiryReceived $mail): bool => $mail->hasTo('sales@example.com')
                && $mail->contactInquiry->email === 'studio@example.com'
                && $mail->envelope()->subject === 'New contact inquiry from Studio Verde'
                && $mail->adminUrl() === url('/admin/contact-inquiries'),
        );
    }

    public function test_request_samples_form_sends_email_when_site_settings_are_enabled(): void
    {
        Mail::fake();

        SiteSetting::query()->create([
            'seo_title' => ['en' => 'Tavolato Veneto'],
            'seo_description' => ['en' => 'Description'],
            'inquiry_mail_enabled' => true,
            'inquiry_mail_to' => 'samples@example.com',
        ]);

        $response = $this->withSession([
            'request_samples_submission_token' => 'token-123',
        ])->post(route('request-samples.store'), [
            'name' => 'Studio Verde',
            'email' => 'studio@example.com',
            'company' => 'Studio Verde',
            'role' => 'Architect / Designer',
            'project_details' => 'We need samples for a hospitality project.',
            'submission_token' => 'token-123',
        ]);

        $response
            ->assertRedirect()
            ->assertSessionHas('samples_status');

        Mail::assertSent(
            ContactInquiryReceived::class,
            fn (ContactInquiryReceived $mail): bool => $mail->hasTo('samples@example.com')
                && $mail->contactInquiry->type === 'samples'
                && $mail->envelope()->subject === 'New sample request from Studio Verde'
                && $mail->adminUrl() === url('/admin/sample-requests'),
        );
    }

    public function test_request_samples_form_ignores_duplicate_submission_with_same_token(): void
    {
        Mail::fake();

        SiteSetting::query()->create([
            'seo_title' => ['en' => 'Tavolato Veneto'],
            'seo_description' => ['en' => 'Description'],
            'inquiry_mail_enabled' => true,
            'inquiry_mail_to' => 'samples@example.com',
        ]);

        $payload = [
            'name' => 'Studio Verde',
            'email' => 'studio@example.com',
            'company' => 'Studio Verde',
            'role' => 'Architect / Designer',
            'project_details' => 'We need samples for a hospitality project.',
            'submission_token' => 'token-123',
        ];

        $this->withSession([
            'request_samples_submission_token' => 'token-123',
        ])->post(route('request-samples.store'), $payload)
            ->assertRedirect()
            ->assertSessionHas('samples_status');

        $this->withSession([
            'request_samples_last_submission_token' => 'token-123',
        ])->post(route('request-samples.store'), $payload)
            ->assertRedirect()
            ->assertSessionHas('samples_status');

        $this->assertDatabaseCount(ContactInquiry::class, 1);

        Mail::assertSentCount(1);
    }

    public function test_contact_form_does_not_send_email_when_site_settings_email_is_invalid(): void
    {
        Mail::fake();

        SiteSetting::query()->create([
            'seo_title' => ['en' => 'Tavolato Veneto'],
            'seo_description' => ['en' => 'Description'],
            'inquiry_mail_enabled' => true,
            'inquiry_mail_to' => 'not-an-email',
        ]);

        $this->withSession([
            'contact_submission_token' => 'token-123',
        ])->post(route('contact.store'), [
            'name' => 'Studio Verde',
            'email' => 'studio@example.com',
            'company' => 'Studio Verde',
            'role' => 'Architect / Designer',
            'project_details' => 'We are sourcing flooring for a boutique hotel.',
            'submission_token' => 'token-123',
        ]);

        Mail::assertNothingSent();
    }

    public function test_contact_form_ignores_duplicate_submission_with_same_token(): void
    {
        Mail::fake();

        SiteSetting::query()->create([
            'seo_title' => ['en' => 'Tavolato Veneto'],
            'seo_description' => ['en' => 'Description'],
            'inquiry_mail_enabled' => true,
            'inquiry_mail_to' => 'sales@example.com',
        ]);

        $payload = [
            'name' => 'Studio Verde',
            'email' => 'studio@example.com',
            'company' => 'Studio Verde',
            'role' => 'Architect / Designer',
            'project_details' => 'We are sourcing flooring for a boutique hotel.',
            'submission_token' => 'token-123',
        ];

        $this->withSession([
            'contact_submission_token' => 'token-123',
        ])->post(route('contact.store'), $payload)
            ->assertRedirect()
            ->assertSessionHas('contact_status');

        $this->withSession([
            'contact_last_submission_token' => 'token-123',
        ])->post(route('contact.store'), $payload)
            ->assertRedirect()
            ->assertSessionHas('contact_status');

        $this->assertDatabaseCount(ContactInquiry::class, 1);

        Mail::assertSentCount(1);
    }

    public function test_contact_form_requires_core_fields(): void
    {
        $response = $this->from(route('contact'))->withSession([
            'contact_submission_token' => 'token-123',
        ])->post(route('contact.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'project_details' => '',
            'submission_token' => 'token-123',
        ]);

        $response
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['name', 'email', 'project_details']);

        $this->assertDatabaseCount(ContactInquiry::class, 0);
    }

    public function test_contact_page_renders_submit_button_label_in_uppercase(): void
    {
        $response = $this->get(route('contact'));

        $response->assertOk();
        $response->assertSee('SUBMIT INQUIRY');
        $response->assertDontSee('>Submit inquiry<', false);
    }

    public function test_request_samples_page_renders_submit_button_label_in_uppercase(): void
    {
        $response = $this->get(route('request-samples'));

        $response->assertOk();
        $response->assertSee('REQUEST SAMPLES');
        $response->assertDontSee('>Request samples<', false);
    }
}
