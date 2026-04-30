<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryReceived;
use App\Models\ContactInquiry;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactInquiryTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_contact_form_stores_an_inquiry(): void
    {
        Mail::fake();

        $response = $this->post(route('contact.store'), [
            'name' => 'Studio Verde',
            'email' => 'studio@example.com',
            'company' => 'Studio Verde',
            'role' => 'Architect / Designer',
            'project_details' => 'We are sourcing flooring for a boutique hotel.',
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

        config([
            'contact.inquiries.mail.enabled' => true,
            'contact.inquiries.mail.to' => 'sales@example.com',
        ]);

        $this->post(route('contact.store'), [
            'name' => 'Studio Verde',
            'email' => 'studio@example.com',
            'company' => 'Studio Verde',
            'role' => 'Architect / Designer',
            'project_details' => 'We are sourcing flooring for a boutique hotel.',
        ]);

        Mail::assertSent(
            ContactInquiryReceived::class,
            fn (ContactInquiryReceived $mail): bool => $mail->hasTo('sales@example.com')
                && $mail->contactInquiry->email === 'studio@example.com',
        );
    }

    public function test_contact_form_requires_core_fields(): void
    {
        $response = $this->from(route('contact'))->post(route('contact.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'project_details' => '',
        ]);

        $response
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['name', 'email', 'project_details']);

        $this->assertDatabaseCount(ContactInquiry::class, 0);
    }
}
