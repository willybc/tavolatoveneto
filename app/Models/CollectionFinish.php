<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['collection_id', 'name', 'subtitle', 'description', 'image_path', 'sort_order', 'is_visible'])]
class CollectionFinish extends Model
{
    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
    }

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'subtitle' => 'array',
            'description' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
