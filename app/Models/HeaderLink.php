<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['position', 'label', 'url', 'sort_order', 'is_visible'])]
class HeaderLink extends Model
{
    protected function casts(): array
    {
        return [
            'label' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
