<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['collection_page_id', 'label', 'value', 'sort_order', 'is_visible'])]
class CollectionSpecificationItem extends Model
{
    public function page(): BelongsTo
    {
        return $this->belongsTo(CollectionPage::class, 'collection_page_id');
    }

    protected function casts(): array
    {
        return [
            'label' => 'array',
            'value' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
