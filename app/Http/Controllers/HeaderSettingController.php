<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HeaderSetting;
use Illuminate\Support\Facades\Storage;

class HeaderSettingController extends Controller
{
    public function index() {
        $header = HeaderSetting::all();
    }
    public function dashboard(Request $request)
    {
        $header = HeaderSetting::first() ?? new HeaderSetting();

        if($request->isMethod('post')) {
            $request->validate([
                'phone' => 'nullable|string|max:50',
                'discount' => 'nullable|string|max:255',
                'logo_type' => 'required|in:text,image',
                'logo_text' => 'nullable|string|max:100',
                'logo_image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
            ]);

            $header->phone = $request->phone;
            $header->discount = $request->discount;
            $header->logo_type = $request->logo_type;

            if ($request->logo_type == 'text') {
                $header->logo_text = $request->logo_text;
                $header->logo_path = null;
            } elseif ($request->logo_type == 'image' && $request->hasFile('logo_image')) {
                if ($header->logo_path) {
                    Storage::delete($header->logo_path); // hapus file lama
                }
                $path = $request->file('logo_image')->store('logos', 'public');
                $header->logo_path = $path;
                $header->logo_text = null;
            }

            $header->save();

            return redirect()->back()->with('success', 'Header updated successfully!');
        }
        return view('admin.dashboard.header.index', compact('header'));
    }


}
