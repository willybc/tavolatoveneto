<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'meta_title',
    'meta_description',
    'image_alt',
    'hero_image_path',
    'mobile_hero_image_path',
    'hero_title',
    'hero_body',
    'story_headline',
    'story_paragraph_one',
    'story_paragraph_two',
    'collections_eyebrow',
    'collections_cta_label',
    'collections_cta_url',
    'finish_eyebrow',
    'finish_headline_first',
    'finish_headline_emphasis',
    'finish_headline_rest',
    'finish_body',
    'finish_cta_label',
    'finish_cta_url',
    'specifications_eyebrow',
    'faq_heading',
    'specifications',
    'is_visible',
])]
class CollectionPage extends Model
{
    public function specificationItems(): HasMany
    {
        return $this->hasMany(CollectionSpecificationItem::class)->orderBy('sort_order');
    }

    public function galleryItems(): HasMany
    {
        return $this->hasMany(CollectionPageGalleryItem::class)->orderBy('sort_order');
    }

    public function faqItems(): HasMany
    {
        return $this->hasMany(CollectionPageFaqItem::class)->orderBy('sort_order');
    }

    protected function casts(): array
    {
        return [
            'meta_title' => 'array',
            'meta_description' => 'array',
            'image_alt' => 'array',
            'hero_title' => 'array',
            'hero_body' => 'array',
            'story_headline' => 'array',
            'story_paragraph_one' => 'array',
            'story_paragraph_two' => 'array',
            'collections_eyebrow' => 'array',
            'collections_cta_label' => 'array',
            'finish_eyebrow' => 'array',
            'finish_headline_first' => 'array',
            'finish_headline_emphasis' => 'array',
            'finish_headline_rest' => 'array',
            'finish_body' => 'array',
            'finish_cta_label' => 'array',
            'specifications_eyebrow' => 'array',
            'faq_heading' => 'array',
            'specifications' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
