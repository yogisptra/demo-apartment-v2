<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitType extends Model
{
    protected $fillable = [
        'slug',
        'code',
        'tag',
        'title',
        'category',
        'zone_key',
        'zone_label',
        'beds',
        'baths',
        'size',
        'facing',
        'price_num',
        'starting_price',
        'status',
        'cover_image',
        'view_image',
        'view_label',
        'description',
        'specs',
        'order',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'price_num' => 'float',
        'specs' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function galleryPhotos(): HasMany
    {
        return $this->hasMany(ShowUnitPhoto::class)->orderBy('order');
    }

    public function photos(): HasMany
    {
        return $this->galleryPhotos();
    }

    public function floorPlans(): HasMany
    {
        return $this->hasMany(FloorPlan::class)->orderBy('order');
    }
}
