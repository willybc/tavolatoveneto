<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'slug',
    'title',
    'description',
    'image_path',
    'hero_image_path',
    'mobile_hero_image_path',
    'hero_image_alt',
    'layout_variant',
    'detail_eyebrow',
    'detail_headline',
    'detail_body',
    'detail_cta_label',
    'detail_cta_url',
    'detail_inverted',
    'finishes_headline',
    'finishes_body',
    'quote_image_path',
    'quote_text',
    'quote_context',
    'quote_details',
    'faq_heading',
    'faq_background',
    'sort_order',
    'show_on_home',
    'home_sort_order',
    'show_in_footer',
    'footer_sort_order',
    'is_visible',
])]
class Collection extends Model
{
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function specifications(): HasMany
    {
        return $this->hasMany(CollectionDetailSpecification::class)->orderBy('sort_order');
    }

    public function galleryItems(): HasMany
    {
        return $this->hasMany(CollectionGalleryItem::class)->orderBy('sort_order');
    }

    public function finishes(): HasMany
    {
        return $this->hasMany(CollectionFinish::class)->orderBy('sort_order');
    }

    public function faqItems(): HasMany
    {
        return $this->hasMany(CollectionFaqItem::class)->orderBy('sort_order');
    }

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'card_title' => 'array',
            'description' => 'array',
            'detail_eyebrow' => 'array',
            'detail_headline' => 'array',
            'detail_body' => 'array',
            'detail_cta_label' => 'array',
            'finishes_headline' => 'array',
            'finishes_body' => 'array',
            'quote_text' => 'array',
            'quote_context' => 'array',
            'quote_details' => 'array',
            'faq_heading' => 'array',
            'hero_image_alt' => 'array',
            'sort_order' => 'integer',
            'show_on_home' => 'boolean',
            'home_sort_order' => 'integer',
            'show_in_footer' => 'boolean',
            'footer_sort_order' => 'integer',
            'detail_inverted' => 'boolean',
            'is_visible' => 'boolean',
        ];
    }
}
