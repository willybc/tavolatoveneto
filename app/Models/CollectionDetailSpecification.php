<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['collection_id', 'label', 'value', 'sort_order', 'is_visible'])]
class CollectionDetailSpecification extends Model
{
    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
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
