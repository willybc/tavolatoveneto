<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['eyebrow', 'headline_prefix', 'headline_emphasis', 'headline_suffix', 'body', 'cta_label', 'cta_url', 'image_path', 'mobile_image_path', 'is_visible'])]
class HomeHero extends Model
{
    protected function casts(): array
    {
        return [
            'eyebrow' => 'array',
            'headline_prefix' => 'array',
            'headline_emphasis' => 'array',
            'headline_suffix' => 'array',
            'body' => 'array',
            'cta_label' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
