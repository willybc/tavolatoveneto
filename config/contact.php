<?php

return [
    'inquiries' => [
        'mail' => [
            'enabled' => env('CONTACT_INQUIRY_MAIL_ENABLED', false),
            'to' => env('CONTACT_INQUIRY_MAIL_TO'),
        ],
    ],
];
