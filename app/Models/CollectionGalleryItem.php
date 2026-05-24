<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['collection_id', 'image_path', 'mobile_image_path', 'thumbnail_image_path', 'alt_text', 'layout_variant', 'sort_order', 'is_visible'])]
class CollectionGalleryItem extends Model
{
    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
    }

    protected function casts(): array
    {
        return [
            'alt_text' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
