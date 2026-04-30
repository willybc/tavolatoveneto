<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['eyebrow', 'headline_line_one', 'headline_line_two', 'headline_line_three', 'headline_line_four', 'is_visible'])]
class TradeStory extends Model
{
    public function paragraphs(): HasMany
    {
        return $this->hasMany(TradeStoryParagraph::class)->orderBy('sort_order');
    }

    protected function casts(): array
    {
        return [
            'eyebrow' => 'array',
            'headline_line_one' => 'array',
            'headline_line_two' => 'array',
            'headline_line_three' => 'array',
            'headline_line_four' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
