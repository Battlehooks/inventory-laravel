<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('products.index');
})->name('home');

Route::get('/salam', function () {
    return view('salam');
})->name('salam');

Route::get('/barang', function () {
    return view('barang.index');
})->name('barang.index');

Route::get('/login', function() {
    return view('login');
})->name('login');

Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);