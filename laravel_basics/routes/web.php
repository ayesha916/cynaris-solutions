<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
Route::get('/api-posts', function () {
    return view('api-posts');
})->name('api-posts');
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::get('/my-account', function () {
        return 'This is a protected account page.';
    })->name('my-account');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
Route::get('/test-log', function () {
    \Illuminate\Support\Facades\Log::info('Week 4 Day 4: Testing Laravel error logging');
    return 'Log entry created successfully!';
});
