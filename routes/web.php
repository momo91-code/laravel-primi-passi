<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/products', function () {
    return view('products');
})->name('products');

Route::get('/ourStory', function () {
    return view('ourStory');
})->name('ourStory');

Route::get('/contactUs', function () {
    return view('contactUs');
})->name('contactUs');

