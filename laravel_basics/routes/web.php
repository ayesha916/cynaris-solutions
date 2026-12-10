<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;

// Home route
Route::get('/', [HomeController::class, 'index']);

// About route
Route::get('/about', function () {
    return 'This is the About page.';
});

// Services route
Route::get('/services', function () {
    return 'Our Services';
});

// Contact GET route
Route::get('/contact', [ContactController::class, 'index']);

// Contact POST route
Route::post('/contact', [ContactController::class, 'submit']);

use App\Http\Controllers\PostController;

Route::resource('posts', PostController::class);
