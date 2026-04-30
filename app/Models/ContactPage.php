<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'meta_title',
    'meta_description',
    'image_alt',
    'image_path',
    'info_eyebrow',
    'info_headline',
    'info_paragraph_one',
    'info_paragraph_two',
    'info_email_label',
    'form_eyebrow',
    'form_full_name_label',
    'form_full_name_placeholder',
    'form_email_label',
    'form_email_placeholder',
    'form_company_label',
    'form_company_placeholder',
    'form_role_label',
    'form_role_placeholder',
    'form_profile_options',
    'form_project_details_label',
    'form_project_details_placeholder',
    'form_submit_label',
    'form_note',
    'is_visible',
])]
class ContactPage extends Model
{
    public function summaryItems(): HasMany
    {
        return $this->hasMany(ContactSummaryItem::class)->orderBy('sort_order');
    }

    protected function casts(): array
    {
        return [
            'meta_title' => 'array',
            'meta_description' => 'array',
            'image_alt' => 'array',
            'info_eyebrow' => 'array',
            'info_headline' => 'array',
            'info_paragraph_one' => 'array',
            'info_paragraph_two' => 'array',
            'info_email_label' => 'array',
            'form_eyebrow' => 'array',
            'form_full_name_label' => 'array',
            'form_full_name_placeholder' => 'array',
            'form_email_label' => 'array',
            'form_email_placeholder' => 'array',
            'form_company_label' => 'array',
            'form_company_placeholder' => 'array',
            'form_role_label' => 'array',
            'form_role_placeholder' => 'array',
            'form_profile_options' => 'array',
            'form_project_details_label' => 'array',
            'form_project_details_placeholder' => 'array',
            'form_submit_label' => 'array',
            'form_note' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
