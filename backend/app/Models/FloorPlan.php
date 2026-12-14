<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FloorPlan extends Model
{
    protected $fillable = ['unit_type_id', 'name', 'size', 'image_path', 'order'];

    public function unitType(): BelongsTo
    {
        return $this->belongsTo(UnitType::class);
    }
}
