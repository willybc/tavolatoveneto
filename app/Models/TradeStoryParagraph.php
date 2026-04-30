<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['trade_story_id', 'body', 'sort_order', 'is_visible'])]
class TradeStoryParagraph extends Model
{
    public function story(): BelongsTo
    {
        return $this->belongsTo(TradeStory::class, 'trade_story_id');
    }

    protected function casts(): array
    {
        return [
            'body' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
