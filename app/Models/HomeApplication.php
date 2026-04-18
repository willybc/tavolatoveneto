<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['eyebrow', 'cta_label', 'cta_url'])]
class HomeApplication extends Model
{
    protected function casts(): array
    {
        return [
            'eyebrow' => 'array',
            'cta_label' => 'array',
        ];
    }
}
