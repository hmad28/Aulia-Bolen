<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(10);
        return view('products.index', compact('products'));
    }

    public function show(Product $product)
    {
        $otherProducts = Product::where('id', '!=', $product->id)->paginate(5);
        $testimonials = Testimonial::all();
        return view('products.show', compact('product', 'otherProducts', 'testimonials'));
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
