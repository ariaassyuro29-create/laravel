<?php

use App\Http\Controllers;
use Illuminate\Support\Facades\Route;

Route::get('products', function () {
    return view('products.index');
    // Route:get('products')
});
