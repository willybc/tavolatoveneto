<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['section', 'label', 'url', 'sort_order', 'is_visible'])]
class HomeFooterLink extends Model
{
    protected function casts(): array
    {
        return [
            'label' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
