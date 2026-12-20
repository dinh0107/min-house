<?php

use App\Http\Controllers\LocationController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Wholesale Catalog Storefront (Direct to Zalo, no cart)
Route::get('/', [StoreController::class, 'index'])->name('home');
Route::get('/san-pham/{product:slug}', [StoreController::class, 'show'])->name('products.show');

// Browser Geolocation capture (requires user permission, rate-limited)
Route::post('/visitor-location', [LocationController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('visitor.location');
