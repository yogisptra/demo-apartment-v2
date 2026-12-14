<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentSection extends Model
{
    protected $fillable = [
        'section_key',
        'eyebrow',
        'title',
        'italic_part',
        'subtitle',
        'cta_text',
        'image_path',
        'payload',
        'order',
        'is_active',
    ];

    protected $casts = [
        'payload' => 'array',
        'is_active' => 'boolean',
    ];
}
