<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'text',
        'button_text',
        'button_link',
        'image',
        // kalau nanti nambah field `is_active`, taro juga di sini
    ];
}
