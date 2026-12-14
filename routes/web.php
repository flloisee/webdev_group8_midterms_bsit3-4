<?php

use App\Http\Controllers\BlogAdd;
use App\Http\Controllers\BlogCreateUser;
use App\Http\Controllers\BlogEditUser;
use App\Http\Controllers\Blogs;
use App\Http\Controllers\BlogUserList;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('blogs');
});

# BLOGS ROUTES

# User Group
Route::group(['prefix' => 'users'], function() {
    # User list
    Route::get('', [BlogUserList::class, 'index'])->name('blogsUserList');

    # Create user
    Route::get('/create', [BlogCreateUser::class, 'index'])->name('blogsCreateUser');
    Route::post('/create', [BlogCreateUser::class, 'addUser'])->name('blogsCreateUser');

    # Edit user
    Route::get('{id}/edit', [BlogEditUser::class, 'index'])->name('blogsEditUser');
    Route::post('{id}/edit', [BlogEditUser::class, 'editUser'])->name('blogsUpdateUser');
});

Route::get('blogs', [Blogs::class, 'index'])->name('blogs');
Route::get('blogs/create', [BlogAdd::class, 'index'])->name('blogsCreate');
Route::post('blogs/create', [BlogAdd::class, 'addBlog'])->name('blogsCreate');

// 404 fallback
Route::fallback(function() {
    return redirect()->route('blogs');
});