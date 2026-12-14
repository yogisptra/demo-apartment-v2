<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShowUnitPhoto extends Model
{
    protected $fillable = ['unit_type_id', 'image_path', 'caption', 'order'];

    public function unitType(): BelongsTo
    {
        return $this->belongsTo(UnitType::class);
    }
}
