<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ProductAdminController;
use App\Http\Controllers\CategoryAdminController;
use App\Http\Controllers\HeaderSettingController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use App\Http\Controllers\TestimonialAdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class)->name('index', 'products.index')->name('show', 'products.show');
Route::resource('testimonial', TestimonialController::class)->name('index', 'testimonial.index')->name('show', 'testimonial.show');
Route::get('aulia-bakery', [LandingPageController::class, 'index'])->name('index');
Route::get('best', [LandingPageController::class, 'best'])->name('best');

Route::get('about', function () {
    return view('pages.about');
})->name('about');

Route::get('contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('faq', function () {
    return view('pages.faq');
})->name('faq');

// Route::get('aulia-bakery/register-aulia', function () {
//     return view('admin.register');
// })->name('register');

Route::get('aulia-bakery/dashboard', function () {
    return view('admin.dashboard.index', ['title' => 'Dashboard', 'account' => Auth::user()]);
})->name('dashboard')->middleware('auth');

Route::resource('category-admin', CategoryAdminController::class)->middleware('auth');
Route::resource('product-admin', ProductAdminController::class)->middleware('auth');
Route::resource('testimonial-admin', TestimonialAdminController::class)->middleware('auth');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::post('products/search', [ProductController::class, 'result'])->name('result');
Route::post('category-admin/search', [CategoryAdminController::class, 'result'])->name('category-admin.result');
Route::post('product-admin/search', [ProductAdminController::class, 'result'])->name('product-admin.result');

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
});

Route::prefix('admin')->group(function () {
    // Header CRUD
    Route::match(['get','post'], 'dashboard', [HeaderSettingController::class, 'dashboard'])->name('admin.dashboard.header.update');
        
    Route::get('slider', [SliderController::class, 'index'])
        ->name('admin.dashboard.slider.index');

    // Slider CRUD
    Route::post('sliders/store', [SliderController::class, 'store'])
        ->name('admin.sliders.store');
    Route::put('/admin/sliders/{slider}', [SliderController::class, 'update'])->name('sliders.update');
    Route::delete('sliders/{slider}', [SliderController::class, 'destroy'])
        ->name('admin.sliders.destroy');
});

