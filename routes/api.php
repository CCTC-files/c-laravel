<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\ProductController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/all-posts', [PostsController::class, 'getAllPosts']);
Route::get('/post/{id}', [PostsController::class, 'show']);

Route::post('/create-post', [PostsController::class, 'store']);

// Product API Routes
Route::get('/products', [ProductController::class, 'index']); // GETS ALL PRODUCTS
Route::post('/products', [ProductController::class, 'store']); // STORES A NEW PRODUCT
Route::get('/products/{id}', [ProductController::class, 'show']); // SHOW 1 PRODUCT
Route::post('/products/{id}', [ProductController::class, 'update']); // UPDATES A PRODUCT
Route::delete('/products/{id}', [ProductController::class, 'destroy']); // DELETES A PRODUCT