<?php

namespace App\Http\Controllers;

use App\Models\CategoryAdmin;
use Illuminate\Http\Request;

class CategoryAdminController extends Controller
{
    public function index()
    {
        $data = ['title' => 'Category'];
        $category = CategoryAdmin::paginate(10);
        return view('admin.category.index', compact('category', 'data'));
    }
    public function show($id)
    {
        $category = CategoryAdmin::where('id', $id)->first();
        return view('admin.category.show', compact('category'));
    }
    public function create()
    {
        return view('admin.category.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|max:30',
        ]);

        CategoryAdmin::create([
            'category_name' => $request->category_name,
        ]);

        return redirect()->route('category-admin.index')->with('success', 'Category created successfully.');
    }
    public function edit(CategoryAdmin $category_admin)
    {
        return view('admin.category.edit', compact('category_admin'));
    }
    public function update(Request $request, CategoryAdmin $category_admin)
    {
        $request->validate([
            'category_name' => 'required|max:30',
        ]);

        $category_admin->update([
            'category_name' => $request->category_name,
        ]);

        return redirect()->route('category-admin.index')->with('success', 'Category updated successfully.');
    }
    public function destroy(CategoryAdmin $category_admin)
    {
        $category_admin->delete();
        return redirect()->route('category-admin.index')->with('success', 'Category deleted successfully.');
    }
    public function result(Request $request)
    {
        if ($request->isMethod('post')) {
            $title = $request->input('category_name');
            $category = CategoryAdmin::where('category_name', 'like', '%' . $title . '%')->paginate(10);
            return view('admin.category.result', compact('category'));
        }
        
        return redirect()->route('category-admin.index')->with('error', 'Invalid request method');
    }
}
