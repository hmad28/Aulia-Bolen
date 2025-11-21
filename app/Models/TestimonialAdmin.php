<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestimonialAdmin extends Model
{
    protected $table = 'testimonials';
    protected $fillable = [
        'testimonial_img',
        'testimonial_name',
        'testimonial_status',
        'testimonial_rating',
        'testimonial_star',
    ];
}
