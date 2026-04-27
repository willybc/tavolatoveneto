<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['eyebrow', 'is_visible'])]
class AboutCertification extends Model
{
    protected function casts(): array
    {
        return [
            'eyebrow' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
