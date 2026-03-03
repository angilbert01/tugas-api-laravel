<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Route 1: /hello
Route::get('/hello', function () {
    return 'Hello Laravel!';
});

// Route 2: /about
Route::get('/about', function () {
    return 'Nama: Angilbert Yohanes Sirait <br> NIM: 245150707111002';
});

// Route 3: /home diarahkan ke HomeController@index
Route::get('/home', [HomeController::class, 'index']);