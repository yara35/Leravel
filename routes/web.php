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
    Route::prefix('/posts')->controller(PostController::class)->group(function () {
        Route::get('/', 'index')->name('posts.index');
        Route::get('/create', 'create')->name('posts.create');
        Route::post('/', 'store')->name('posts.store');
        Route::get('/trashed', 'trashed')->name('posts.trashed');
        Route::get('/{id}/force-delete', 'forceDelete')->name('posts.forceDelete');
        Route::get('/{id}/restore', 'restore')->name('posts.restore');
        Route::get('/{id}/edit', 'edit')->name('posts.edit');
        Route::put('/{id}', 'update')->name('posts.update');
        Route::delete('/{id}', 'destroy')->name('posts.destroy');
        Route::get('/{id}', 'show')->name('posts.show');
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




