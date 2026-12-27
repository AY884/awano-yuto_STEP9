<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\LikeController;

Auth::routes();

Route::get('/index', [ProductController::class, 'index'])->name('index');

Route::get('/', [ProductController::class, 'index'])->name('products.index');

// お問い合わせページ
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/products/{id}', [ProductController::class, 'detail'])->name('products.detail')->whereNumber('id');

Route::middleware('auth')->group(function () {//ログインユーザーだけアクセス可
    Route::get('/mypage', [UserController::class, 'mypage'])->name('mypage');

    Route::get('/account/edit', [UserController::class, 'edit'])->name('account.edit');
    Route::patch('/account', [UserController::class, 'update'])->name('account.update');

    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');

    Route::get('/myproducts/{id}', [ProductController::class, 'show'])->name('products.show')->whereNumber('id');
    Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('products.edit')->whereNumber('id');
    Route::delete('/destroy/{id}', [ProductController::class, 'destroy'])->name('products.destroy')->whereNumber('id');
    Route::patch('/products/{product}', [ProductController::class, 'update'])->name('products.update');

    Route::get('/products/{product}/purchase', [SaleController::class, 'create'])->name('purchase.create');
    Route::post('/products/{product}/purchase', [SaleController::class, 'store'])->name('purchase.store');

    Route::post('/products/{product}/like', [LikeController::class, 'toggle'])->name('products.like');
});
