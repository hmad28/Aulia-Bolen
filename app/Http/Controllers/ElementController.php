<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HeaderSetting;

class HomeController extends Controller
{
    public function index()
    {
        $header = HeaderSetting::first(); // ambil data header
        return view('aulia-bakery-pages.elements.header', compact('header'));
    }
}

