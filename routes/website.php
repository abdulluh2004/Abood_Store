<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\website\WebsiteController;
use App\Http\Controllers\website\AddToCartController;
use App\Http\Controllers\website\AddTowishlistController;
// index
Route::get('/', [WebsiteController::class, 'index'])->name('website.index');
// categories
Route::get('/categories', [WebsiteController::class, 'getCategories'])->name('getCategories');
Route::get('/categories/trend', [WebsiteController::class, 'getTrendCategories'])->name('TrendCategories');
Route::get('/categories/{category_slug}', [WebsiteController::class, 'getCategoriesBySlug'])->name('getCategoriesBySlug');
// products
Route::get('/products', [WebsiteController::class, 'getProducts'])->name('getProducts');
Route::get('/products/trend', [WebsiteController::class, 'getTrendProducts'])->name('TrendProducts');
Route::get('/products/{category_slug}/{product_slug}', [WebsiteController::class, 'getProductsBySlug'])->name('getProductsBySlug');
Route::group(
    [
        'prefix' => 'product',
        'middleware' => 'auth',
    ],
    function () {
        // cart route
        Route::get('/cart', [AddToCartController::class, 'index'])->name('cart.index');
        Route::post('/cart/{product}', [AddToCartController::class, 'AddToCart'])->name('cart.addToCart');
        Route::put('/cart/{cart}/{product}', [AddToCartController::class, 'UpdateQty'])->name('cart.UpdateQty');
        Route::delete('/cart/{cart}', [AddToCartController::class, 'destroy'])->name('cart.destroy');
        // wishlist route
        Route::get('/wishlist', [AddTowishlistController::class, 'index'])->name('wishlist.index');
        Route::post('/wishlist/{product}', [AddTowishlistController::class, 'AddTowishlist'])->name('wishlist.AddTowishlist');
        Route::delete('/wishlist/{product}', [AddTowishlistController::class, 'destroy'])->name('wishlist.destroy');
    }
);
