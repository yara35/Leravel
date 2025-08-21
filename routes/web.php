<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::controller(PostController::class)->group(function () {
        Route::get('/posts', 'index')->name('posts.index');
        Route::get('/posts/create', 'create')->name('posts.create');
        Route::post('/posts', 'store')->name('posts.store');
        Route::get('/posts/trashed', 'trashed')->name('posts.trashed');
        Route::get('/posts/{id}/force-delete', 'forceDelete')->name('posts.forceDelete');
        Route::get('/posts/{id}/restore', 'restore')->name('posts.restore');
        Route::get('/posts/{id}/edit', 'edit')->name('posts.edit');
        Route::put('/posts/{id}', 'update')->name('posts.update');
        Route::delete('/posts/{id}', 'destroy')->name('posts.destroy');
        Route::get('/posts/{id}', 'show')->name('posts.show');
    });
        

    // Route::resource('posts', PostController::class);
    Route::resource('users', UserController::class);

    Route::post('/posts/{slug}/comments', [CommentController::class, 'store'])->name('comments.store');
    // Admin routes
    Route::middleware('admin.only')->group(function () {
        Route::get('/admin/users', [AdminController::class, 'usersList'])->name('admin.users.index');
        Route::patch('/admin/users/{user}/role', [AdminController::class, 'changeUserRole'])->name('admin.users.changeRole');
    });    
    
});

require __DIR__.'/auth.php';




