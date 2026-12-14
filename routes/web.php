<?php

use App\Http\Controllers\BlogAdd;
use App\Http\Controllers\Blogs;
use App\Http\Controllers\BlogUserList;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('blogs');
});

# BLOGS ROUTES
Route::get('blogs', [Blogs::class, 'index'])->name('blogs');
Route::get('blogs/users', [BlogUserList::class, 'index'])->name('blogsUserList');
Route::post('blogs/users', [BlogUserList::class, 'addUser'])->name('blogsUserList');
Route::get('blogs/create', [BlogAdd::class, 'index'])->name('blogsCreate');
Route::post('blogs/create', [BlogAdd::class, 'addBlog'])->name('blogsCreate');

// 404 fallback
Route::fallback(function() {
    return redirect()->route('blogs');
});