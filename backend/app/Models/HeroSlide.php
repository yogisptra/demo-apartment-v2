<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = [
        'index_label',
        'title',
        'kicker',
        'description',
        'cta_label',
        'cta_target',
        'image_path',
        'object_position',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
