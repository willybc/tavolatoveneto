<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['collection_page_id', 'question', 'answer', 'sort_order', 'is_visible'])]
class CollectionPageFaqItem extends Model
{
    public function page(): BelongsTo
    {
        return $this->belongsTo(CollectionPage::class, 'collection_page_id');
    }

    protected function casts(): array
    {
        return [
            'question' => 'array',
            'answer' => 'array',
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
        ];
    }
}
