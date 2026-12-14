<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeveloperPartner extends Model
{
    protected $fillable = ['name', 'role', 'logo_path', 'dark_logo_path', 'order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
