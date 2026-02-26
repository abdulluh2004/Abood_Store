<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\CustomersController;
use App\Http\Controllers\Admin\CategoriesController;

Route::group(
    [
        'middleware' => ['is_admin', 'auth'],
        'prefix' => 'admin/'
    ],
    function () {
        Route::get('dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('customers', [CustomersController::class, 'index'])->name('admin.customers');
        Route::get('customers/{customer}', [CustomersController::class, 'getCustomer'])->name('admin.getCustomer');
        Route::get('orders' , [AdminController::class , 'get_orders'])->name('orders');
        Route::get('orders/{id}' , [AdminController::class , 'single_order'])->name('orders.show');
        Route::get('payments' , [AdminController::class , 'get_payments'])->name('payments');
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::resource('categories', CategoriesController::class)->names('categories');
        Route::resource('products', ProductsController::class)->names('products');
    }

);
