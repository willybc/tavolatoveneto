<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['eyebrow', 'headline_line_one', 'headline_line_two', 'headline_prefix', 'headline_emphasis', 'is_visible'])]
class TradeClosing extends Model
{
    public function links(): HasMany
    {
        return $this->hasMany(TradeClosingLink::class)->orderBy('sort_order');
    }

    protected function casts(): array
    {
        return [
            'eyebrow' => 'array',
            'headline_line_one' => 'array',
            'headline_line_two' => 'array',
            'headline_prefix' => 'array',
            'headline_emphasis' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
