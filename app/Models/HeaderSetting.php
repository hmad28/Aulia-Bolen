<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeaderSetting extends Model
{
    protected $fillable = [
        'phone', 'discount', 'logo_type', 'logo_text', 'logo_path'
    ];
}
