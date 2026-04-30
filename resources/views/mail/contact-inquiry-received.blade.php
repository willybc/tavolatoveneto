<x-mail::message>
# New contact inquiry

A visitor submitted the contact form.

| Field | Value |
| --- | --- |
| Name | {{ $contactInquiry->name }} |
| Email | {{ $contactInquiry->email }} |
| Company | {{ $contactInquiry->company ?: 'Not provided' }} |
| Role | {{ $contactInquiry->role ?: 'Not provided' }} |
| Locale | {{ $contactInquiry->locale }} |
| IP address | {{ $contactInquiry->ip_address ?: 'Not available' }} |

## Project details

{{ $contactInquiry->project_details }}

<x-mail::button :url="url('/admin/contact-inquiries')">
Review inquiries
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
