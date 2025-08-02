<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Auth;

// 記事リスト
Route::get('/list', [ArticleController::class, 'showList'])->name('list');

// 認証ルート
Auth::routes();

// 商品一覧（トップページ）
Route::get('/home', [ProductController::class, 'index'])->name('home');

// 商品詳細
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// 商品編集画面
Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');

// 商品更新処理
Route::put('/product/{id}', [ProductController::class, 'update'])->name('product.update');

// 商品新規登録
Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
Route::post('/product', [ProductController::class, 'store'])->name('product.store');

