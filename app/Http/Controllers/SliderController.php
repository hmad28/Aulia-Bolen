<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::all();
        return view('admin.dashboard.slider.index', compact('sliders'));
    }

    public function update(Request $request, Slider $slider)
    {
        $request->validate([
            'text' => 'required|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $slider->text = $request->text;
        $slider->button_text = $request->button_text;
        $slider->button_link = $request->button_link;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('sliders', 'public');
            $slider->image = $imagePath;
        }

        $slider->save();

        return redirect()->route('admin.dashboard.slider.index')->with('success', 'Slider updated!');
    }

    public function destroy(Slider $slider)
    {
        $slider->update([
            'text' => null,
            'button_text' => null,
            'button_link' => null,
            'image' => null,
        ]);

        return redirect()->route('admin.dashboard.slider.index')->with('success', 'Slider cleared!');
    }
}
