<?php

use App\Http\Controllers\Back\PostController;
use App\Http\Controllers\Back\TestimonialController;
use App\Http\Controllers\Front\FrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'index'])->name('front.home');
Route::get('/shop', [FrontController::class, 'shop'])->name('front.shop');
Route::get('/about', [FrontController::class, 'about'])->name('front.about');
Route::get('/services', [FrontController::class, 'services'])->name('front.services');
Route::get('/blog', [FrontController::class, 'blog'])->name('front.blog');
Route::get('/contact', [FrontController::class, 'contact'])->name('front.contact');
Route::get('/cart', [FrontController::class, 'cart'])->name('front.cart');

Route::middleware(['auth', 'verified'])->prefix('dashboard')->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('posts', PostController::class)->names('back.posts');
    Route::resource('testimonials', TestimonialController::class)->names('back.testimonials');
});

require __DIR__.'/auth.php';