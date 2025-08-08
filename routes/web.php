<?php

use App\Http\Controllers\ProductController;
use App\Models\Category;
use App\Models\Manufacturer;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('index-product');
Route::get('/products/create', [ProductController::class, 'create'])->name('create-product');
Route::post('/products/store', [ProductController::class, 'store'])->name('store-product');
Route::get('/products/{product_id}/edit', [ProductController::class, 'edit'])->name('edit-product');
Route::post('/products/{product_id}/update', [ProductController::class, 'update'])->name('update-product');
Route::delete('/products/{product_id}/delete', [ProductController::class, 'destroy'])->name('destroy-product');
