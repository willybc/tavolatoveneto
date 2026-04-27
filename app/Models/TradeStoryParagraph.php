<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['body', 'sort_order', 'is_visible'])]
class TradeStoryParagraph extends Model
{
    protected function casts(): array
    {
        return [
            'body' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
