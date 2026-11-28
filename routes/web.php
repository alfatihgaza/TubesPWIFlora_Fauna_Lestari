<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama' => 'Gaza Orluq Al Fatih',
        'kelas' => 'D4SM-48-04',
        'nim' => '707082400095',
    ]);
});

Route::view('/contact', 'pages.contact');

// Routing CRUD Product
Route::get('/product', [ProductController::class, 'index']);
// Wajib diletakkan di atas /product/{id} agar tidak dianggap sebagai {id}
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);
Route::post('/product', [ProductController::class, 'store']);
Route::get('/product/{id}', [ProductController::class, 'show']);
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
Route::put('/product/{id}', [ProductController::class, 'update']);
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// Routing Resource Controller untuk Kategori Produk
Route::resource('/category', CategoryController::class);