<x-mail::message>
# {{ $contactInquiry->type === 'samples' ? 'New sample request' : 'New contact inquiry' }}

{{ $contactInquiry->type === 'samples' ? 'A visitor submitted the request samples form.' : 'A visitor submitted the contact form.' }}

| Field | Value |
| --- | --- |
| Inquiry type | {{ $contactInquiry->type === 'samples' ? 'Request samples' : 'Contact' }} |
| Name | {{ $contactInquiry->name }} |
| Email | {{ $contactInquiry->email }} |
| Company | {{ $contactInquiry->company ?: 'Not provided' }} |
| Role | {{ $contactInquiry->role ?: 'Not provided' }} |
| Locale | {{ $contactInquiry->locale }} |
| IP address | {{ $contactInquiry->ip_address ?: 'Not available' }} |

## Project details

{{ $contactInquiry->project_details }}

<x-mail::button :url="$contactInquiry->type === 'samples' ? url('/admin/sample-requests') : url('/admin/contact-inquiries')">
{{ $contactInquiry->type === 'samples' ? 'Review sample requests' : 'Review inquiries' }}
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
