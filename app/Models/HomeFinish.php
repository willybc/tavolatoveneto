<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['eyebrow', 'headline_first', 'headline_emphasis', 'headline_rest', 'body', 'process_headline', 'process_body', 'features'])]
class HomeFinish extends Model
{
    protected function casts(): array
    {
        return [
            'eyebrow' => 'array',
            'headline_first' => 'array',
            'headline_emphasis' => 'array',
            'headline_rest' => 'array',
            'body' => 'array',
            'process_headline' => 'array',
            'process_body' => 'array',
            'features' => 'array',
        ];
    }
}
