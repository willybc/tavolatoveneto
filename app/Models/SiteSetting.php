<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['seo_title', 'seo_description', 'contact_phone', 'contact_email', 'inquiry_mail_enabled', 'inquiry_mail_to', 'copyright', 'og_image', 'logo_path'])]
class SiteSetting extends Model
{
    public function shouldSendInquiryNotifications(): bool
    {
        return $this->inquiry_mail_enabled
            && filter_var($this->inquiry_mail_to, FILTER_VALIDATE_EMAIL) !== false;
    }

    protected function casts(): array
    {
        return [
            'seo_title' => 'array',
            'seo_description' => 'array',
            'copyright' => 'array',
            'inquiry_mail_enabled' => 'boolean',
        ];
    }
}
