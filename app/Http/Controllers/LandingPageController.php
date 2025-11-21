<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use App\Models\HeaderSetting;
use App\Http\Controllers\Controller;

class LandingPageController extends Controller
{
    public function index()
    {
        $products = Product::paginate(10);
        $person = Testimonial::all();
        $header = HeaderSetting::first();
        $sliders = \App\Models\Slider::whereNotNull('image') // hanya yang ada gambar
        ->get();

        return view('index', compact('products', 'person', 'header', 'sliders'));
    }
    public function best()
    {
        $products = Product::paginate(10);
        return view('pages.best', compact('products'));
    }
    public function result(Request $request)
    {
        if ($request->isMethod('post')) {
            $title = $request->input('product_name');
            $products = Product::where('product_name', 'like', '%' . $title . '%')->paginate(10);
            return view('products.result', compact('products'));
        }
        
        return redirect()->route('products.index')->with('error', 'Invalid request method');
    }
}
