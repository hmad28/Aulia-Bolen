<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function editProfile()
    {
        return view('user.edit', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
            'user_img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();

        // Upload gambar baru (kalau ada)
        if ($request->hasFile('user_img')) {
            if ($user->user_img && file_exists(public_path('storage/profile/' . $user->user_img))) {
                unlink(public_path('storage/profile/' . $user->user_img));
            }

            $imgName = uniqid() . '.' . $request->user_img->extension();
            $request->user_img->move(public_path('storage/profile'), $imgName);
            $user->user_img = $imgName;
        }

        // Update email dan password
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

        Auth::logout();
        return redirect()->route('login')->with('success', 'Berhasil update. Silakan login ulang.');
    }
}
