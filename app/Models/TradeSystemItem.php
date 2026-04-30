<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['trade_system_id', 'display_number', 'title', 'body', 'bullets', 'sort_order', 'is_visible'])]
class TradeSystemItem extends Model
{
    public function system(): BelongsTo
    {
        return $this->belongsTo(TradeSystem::class, 'trade_system_id');
    }

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'body' => 'array',
            'bullets' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
