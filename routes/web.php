<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [App\Http\Controllers\ProductController::class, 'index'])->name('product');
Route::post('/productloaddt', [App\Http\Controllers\ProductController::class, 'productloaddt'])->name('productloaddt');
Route::post('/productform', [App\Http\Controllers\ProductController::class, 'productform'])->name('productform');
Route::post('/productsave', [App\Http\Controllers\ProductController::class, 'productsave'])->name('productsave');