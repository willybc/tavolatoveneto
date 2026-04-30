<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['trade_closing_id', 'label', 'url', 'sort_order', 'is_visible'])]
class TradeClosingLink extends Model
{
    public function closing(): BelongsTo
    {
        return $this->belongsTo(TradeClosing::class, 'trade_closing_id');
    }

    protected function casts(): array
    {
        return [
            'label' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
