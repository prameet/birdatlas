<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Page extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'content',
        'meta_title',
        'meta_description',
        'is_active',
        'created_by',
        'updated_by',

        // Branding & Navigation
        'site_title',
        'nav_about',
        'nav_features',
        'nav_contact',

        // Hero Section
        'hero_title',
        'hero_subtitle',
        'hero_button_text',

        // Content Sections
        'features_title',
        'features_content',
        'about_content',

        // Contact & Footer
        'contact_title',
        'contact_content',
        'footer_brand',
        'footer_description',

        // Footer Navigation
        'footer_nav_title_1',
        'footer_nav_title_2',
        'footer_nav_title_3',

        'footer_link_1_1',
        'footer_link_1_2',
        'footer_link_1_3',
        'footer_link_1_4',

        'footer_link_2_1',
        'footer_link_2_2',
        'footer_link_2_3',
        'footer_link_2_4',

        'footer_link_3_1',
        'footer_link_3_2',
        'footer_link_3_3',

        // Copyright
        'footer_copyright',
        'footer_tagline',

        // Additional Sections
        'additional_sections',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBySlug($query, $slug)
    {
        return $query->where('slug', $slug);
    }

    public function getMetaTitleAttribute($value)
    {
        return $value ?: $this->title;
    }
}
