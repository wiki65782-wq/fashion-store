<?php

use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
    
});
Route::view('/sale', 'sale')->name('sale');
Route::view('/product/viscose-suit', 'viscose-detail')->name('product.viscose');
Route::view('/product/sequin-suit', 'sequin-detail')->name('product.sequin');
Route::view('/cart', 'cart')->name('cart');
Route::view('/checkout', 'checkout')->name('checkout');



