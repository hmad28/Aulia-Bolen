<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductAdmin extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'product_img',
        'product_name',
        'product_price',
        'category_id',
        'product_description',
        'product_composition',
        'is_best_seller',
    ];

    public function category()
    {
        return $this->belongsTo(CategoryAdmin::class);
    }
}
