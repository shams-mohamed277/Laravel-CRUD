<?php

use Illuminate\Support\Facades\Route;

Route::get('/products', function () {
    return view('index');
});
use App\Http\controllers\ProductController;

Route::resource('products',ProductController::class);