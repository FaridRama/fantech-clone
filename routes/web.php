<?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\HomeController;
// use App\Http\Controllers\GamingController;
// use App\Http\Controllers\SmartLifeController;
// use App\Http\Controllers\PromoController;
// use App\Http\Controllers\ContactController;
// use App\Http\Controllers\ProfileController;
// use App\Http\Controllers\WishlistController;
// use App\Http\Controllers\CartController;

// Route::get('/', [HomeController::class, 'index']);
// Route::get('/gaming', [GamingController::class, 'index']);
// Route::get('/smart-life', [SmartLifeController::class, 'index']);
// Route::get('/promo', [PromoController::class, 'index']);
// Route::get('/contact', [ContactController::class, 'index']);
// Route::get('/profile', [ProfileController::class, 'index']);
// Route::get('/wishlist', [WishlistController::class, 'index']);
// Route::get('/cart', [CartController::class, 'index']);

// / : pathh yang diakses url
// view : blade yang dimunculkan
// name : identitas untuk pemanggilan route

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/gaming', function () {
    return view('pages.gaming');
})->name('gaming');

Route::get('/smart-life', function () {
    return view('pages.smart_life');
})->name('smart_life');

Route::get('/promo', function () {
    return view('pages.promo');
})->name('promo');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');
