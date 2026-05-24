<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['collection_page_id', 'image_path', 'mobile_image_path', 'thumbnail_image_path', 'alt_text', 'sort_order', 'is_visible'])]
class CollectionPageGalleryItem extends Model
{
    public function page(): BelongsTo
    {
        return $this->belongsTo(CollectionPage::class, 'collection_page_id');
    }

    protected function casts(): array
    {
        return [
            'alt_text' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
