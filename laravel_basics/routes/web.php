
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    Route::get('/api-posts', function () {
        return view('api-posts');
    })->name('api-posts');

    Route::resource('posts', PostController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/my-account', function () {
        return 'This is a protected account page.';
    })->name('my-account');
});

Route::get('/test-log', function () {
    \Illuminate\Support\Facades\Log::info(
        'Week 4 Day 4: Testing Laravel error logging'
    );

    return 'Log entry created successfully!';
});

require __DIR__.'/auth.php';
