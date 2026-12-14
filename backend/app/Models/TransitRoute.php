<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransitRoute extends Model
{
    protected $fillable = ['mins', 'label', 'map_url', 'order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
