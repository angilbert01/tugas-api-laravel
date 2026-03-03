<?php

use Illuminate\Support\Facades\Route;

// Route API 1: /status
Route::get('/status', function () {
    return response()->json([
        'app' => 'Todo API',
        'status' => 'running'
    ]);
});

// Route API 2: /greet/{name}
Route::get('/greet/{name}', function ($name) {
    return response()->json([
        'message' => "Hello, {$name}!"
    ]);
});