<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultant extends Model
{
    protected $fillable = ['name', 'role', 'order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
