<?php

namespace App\Mail;

use App\Models\ContactInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactInquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public ContactInquiry $contactInquiry) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subjectPrefix = $this->contactInquiry->type === 'samples'
            ? 'New sample request'
            : 'New contact inquiry';

        return new Envelope(
            subject: "{$subjectPrefix} from {$this->contactInquiry->name}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.contact-inquiry-received',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    public function heading(): string
    {
        return $this->contactInquiry->type === 'samples'
            ? 'New sample request'
            : 'New contact inquiry';
    }

    public function intro(): string
    {
        return $this->contactInquiry->type === 'samples'
            ? 'A visitor submitted the request samples form.'
            : 'A visitor submitted the contact form.';
    }

    public function inquiryTypeLabel(): string
    {
        return $this->contactInquiry->type === 'samples'
            ? 'Request samples'
            : 'Contact';
    }

    public function adminUrl(): string
    {
        return $this->contactInquiry->type === 'samples'
            ? url('/admin/sample-requests')
            : url('/admin/contact-inquiries');
    }

    public function adminButtonLabel(): string
    {
        return $this->contactInquiry->type === 'samples'
            ? 'Review sample requests'
            : 'Review inquiries';
    }
}
