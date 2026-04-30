<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['contact_page_id', 'title', 'body', 'sort_order', 'is_visible'])]
class ContactSummaryItem extends Model
{
    public function contactPage(): BelongsTo
    {
        return $this->belongsTo(ContactPage::class);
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
