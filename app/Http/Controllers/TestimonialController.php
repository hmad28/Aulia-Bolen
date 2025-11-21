<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $person = Testimonial::paginate(6);
        return view('testimonial.index', compact('person'));
    }
}
