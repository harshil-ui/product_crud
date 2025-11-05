<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::prefix('categories')
    ->name('category.')
    ->controller(CategoryController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{category}/edit', 'edit')->name('edit');
        Route::post('/{category}/update', 'update')->name('update');
        Route::delete('/{category}', 'destroy')->name('delete');
    });

Route::prefix('products')
    ->name('product.')
    ->controller(ProductController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{product}/edit', 'edit')->name('edit');
        Route::post('/{product}/update', 'update')->name('update');
        Route::delete('/{product}', 'destroy')->name('delete');
    });

Route::delete('/product-image/{image}', [ProductController::class, 'deleteImage'])
    ->name('product.image.delete');
