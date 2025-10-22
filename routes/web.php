<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*Route::get('/feed', function () {
    return view('feed');
})->middleware(['auth', 'verified'])->name('feed');*/



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/settings', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/feed', [PostController::class, 'index'])->name('posts.index');
    //Route::get('/feed', [App\Http\Controllers\HomeController::class, 'index'])->name('feed');
    Route::get('/search',[ProfileController::class, 'search'])->name('profile.search');
});

require __DIR__.'/auth.php';

Auth::routes();

