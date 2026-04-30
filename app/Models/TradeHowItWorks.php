<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['eyebrow', 'is_visible'])]
class TradeHowItWorks extends Model
{
    public function items(): HasMany
    {
        return $this->hasMany(TradeHowItWorksItem::class)->orderBy('sort_order');
    }

    protected function casts(): array
    {
        return [
            'eyebrow' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
