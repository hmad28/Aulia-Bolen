<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\CategoryAdmin;
use Illuminate\Http\Request;

class ProductAdminController extends Controller
{
    public function index()
    {
        $data = ['title' => 'Product'];
        $products = Product::with('category')->paginate(10);
        return view('admin.product.index', compact('products', 'data'));
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('admin.product.show', compact('product'));
    }

    public function create()
    {
        $categories = CategoryAdmin::all(); // biar bisa pilih kategori
        return view('admin.product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_img' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'product_name' => 'required|max:60',
            'product_price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'product_description' => 'required|max:255',
            'product_composition' => 'required|max:255',
        ]);

        $imageName = time() . '.' . $request->product_img->extension();
        $request->product_img->move(public_path('images'), $imageName);

        Product::create([
            'product_img' => $imageName,
            'product_name' => $request->product_name,
            'product_price' => $request->product_price,
            'category_id' => $request->category_id,
            'product_description' => $request->product_description,
            'product_composition' => $request->product_composition,
        ]);

        return redirect()->route('product-admin.index')->with('success', 'The product has been created successfully!');
    }

    public function edit(Product $product)
    {
        $categories = CategoryAdmin::all();
        return view('admin.product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'product_img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'product_name' => 'required|max:60',
            'product_price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'product_description' => 'required|max:255',
            'product_composition' => 'required|max:255',
        ]);

        $data = $request->only(['product_name', 'product_price', 'category_id', 'product_description', 'product_composition']);

        if ($request->hasFile('product_img')) {
            $imageName = time() . '.' . $request->product_img->extension();
            $request->product_img->move(public_path('images'), $imageName);
            $data['product_img'] = $imageName;
        }

        $product->update($data);

        return redirect()->route('product-admin.index')->with('success', 'The product ' . $product->product_name . ' has been updated successfully!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('product-admin.index')->with('success', 'The product ' . $product->product_name . ' has been deleted successfully!');
    }

    public function result(Request $request)
    {
        if ($request->isMethod('post')) {
            $title = $request->input('product_name');
            $products = Product::where('product_name', 'like', '%' . $title . '%')->paginate(10);
            return view('admin.product.result', compact('products'));
        }
        
        return redirect()->route('product-admin.index')->with('error', 'Invalid request method');
    }
}
