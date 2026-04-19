<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['seo_title', 'seo_description', 'contact_phone', 'contact_email', 'copyright', 'og_image', 'logo_path'])]
class SiteSetting extends Model
{
    protected function casts(): array
    {
        return [
            'seo_title' => 'array',
            'seo_description' => 'array',
            'copyright' => 'array',
        ];
    }
}
