<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about us');
})->name('about');

Route::get('/service', function () {
    return view('service');
})->name('service');