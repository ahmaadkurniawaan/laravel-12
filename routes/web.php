<?php

use Illuminate\Support\Facades\Route;

//import product controller
use App\Http\Controllers\ProductController;

//import category controller
use App\Http\Controllers\CategoryController;

//route resource for products
Route::resource('/products', ProductController::class);

//route resource for categories
Route::resource('/categories', CategoryController::class);

Route::get('/', function () {
    return view('welcome');
});