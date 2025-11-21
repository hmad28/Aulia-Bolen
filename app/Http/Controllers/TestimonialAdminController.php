<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use App\Models\TestimonialAdmin;
use Illuminate\Http\Request;

class TestimonialAdminController extends Controller
{
     public function index()
    {
        $data = ['title' => 'Testimonial'];
        $person = TestimonialAdmin::all();
        return view('admin.testimonial.index', compact('person', 'data'));
    }

    public function show($id)
    {
        $person = TestimonialAdmin::where('id', $id)->first();
        return view('admin.testimonial.show', compact('person'));
    }

    public function create()
    {
       $person = TestimonialAdmin::all();
        return view('admin.testimonial.create', compact('person'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'testimonial_img' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'testimonial_name' => 'required|max:30',
            'testimonial_status' => 'required|max:20',
            'testimonial_rating' => 'required|max:255',
            'testimonial_star' => 'required|integer|between:1,5',
        ]);

        $imageName = time() . '.' . $request->testimonial_img->extension();
        $request->testimonial_img->move(public_path('images'), $imageName);

        TestimonialAdmin::create([
            'testimonial_img' => $imageName,
            'testimonial_name' => $request->testimonial_name,
            'testimonial_status' => $request->testimonial_status,
            'testimonial_rating' => $request->testimonial_rating,
            'testimonial_star' => $request->testimonial_star,
        ]);

        
        return redirect()->route('testimonial-admin.index')->with('success', 'The testimonial has been created successfully!');
    }
    public function edit(TestimonialAdmin $testimonial_admin)
    {
        return view('admin.testimonial.edit', compact('testimonial_admin'));
    }

    public function update(Request $request, TestimonialAdmin $testimonial_admin)
    {
        $request->validate([
            'testimonial_img' => 'image|mimes:jpg,jpeg,png|max:2048',
            'testimonial_name' => 'required|max:30',
            'testimonial_status' => 'required|max:20',
            'testimonial_rating' => 'required|max:255',
            'testimonial_star' => 'required',
        ]);

        if ($request->hasFile('testimonial_img')) {
            $imageName = time() . '.' . $request->testimonial_img->extension();
            $request->testimonial_img->move(public_path('images'), $imageName);
            $testimonial_admin->testimonial_img = $imageName;
        }

        $testimonial_admin->testimonial_name = $request->testimonial_name;
        $testimonial_admin->testimonial_status = $request->testimonial_status;
        $testimonial_admin->testimonial_rating = $request->testimonial_rating;
        $testimonial_admin->testimonial_star = $request->testimonial_star;

        $testimonial_admin->save();

        return redirect()->route('testimonial-admin.index')->with('success', 'The testimonial has been updated successfully!');
    }
    public function destroy(TestimonialAdmin $testimonial_admin)
    {
        $testimonial_admin->delete();
        return redirect()->route('testimonial-admin.index')->with('success', 'The testimonial has been deleted successfully!');
    }
}
