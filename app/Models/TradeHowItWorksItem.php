<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['trade_how_it_works_id', 'display_number', 'title', 'body', 'sort_order', 'is_visible'])]
class TradeHowItWorksItem extends Model
{
    public function section(): BelongsTo
    {
        return $this->belongsTo(TradeHowItWorks::class, 'trade_how_it_works_id');
    }

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'body' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
