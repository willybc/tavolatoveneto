<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['eyebrow', 'headline_prefix', 'headline_emphasis', 'headline_suffix', 'paragraph_one', 'paragraph_two', 'offer_eyebrow', 'is_visible'])]
class TradeAccess extends Model
{
    protected function casts(): array
    {
        return [
            'eyebrow' => 'array',
            'headline_prefix' => 'array',
            'headline_emphasis' => 'array',
            'headline_suffix' => 'array',
            'paragraph_one' => 'array',
            'paragraph_two' => 'array',
            'offer_eyebrow' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
