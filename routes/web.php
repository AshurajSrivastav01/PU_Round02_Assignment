<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('product/list');
});

Route::get('/cart', function () {
    return view('cart');
});
