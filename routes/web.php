<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogCreateUser;
use App\Http\Controllers\BlogEditUser;
use App\Http\Controllers\BlogUserController;
use App\Http\Controllers\BlogUserList;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('blog');
});

# BLOGS ROUTES

# User Group
Route::group(['prefix' => 'users'], function() {
    # User list
    Route::get('', [BlogUserController::class, 'showUserList'])->name('blogsUserList');

    # Create user
    Route::get('/create', [BlogUserController::class, 'showCreateUser'])->name('blogsCreateUser');
    Route::post('/create', [BlogUserController::class, 'addUser'])->name('blogsCreateUser');

    # Edit user
    Route::get('{id}/edit', [BlogUserController::class, 'showEditUser'])->name('blogsEditUser');
    Route::post('{id}/edit', [BlogUserController::class, 'editUser'])->name('blogsUpdateUser');
});

Route::group(['prefix'=> 'blogs'], function () {
    Route::get('', [BlogController::class,'index'])->name('blog');

    Route::get('create', [BlogController::class, 'addBlogView'])->name('blog.create');
    Route::post('create', [BlogController::class, 'addBlog'])->name('blog.create');

    Route::get('{id}/edit', [BlogController::class,'editBlogView'])->name('blog.edit');
    Route::post('{id}/edit', [BlogController::class,'editBlog'])->name('blog.update');

    Route::get('delete' , [BlogController::class,'deleteBlogView'])->name('blog.delete');

    Route::get('{id}', [BlogController::class,'viewBlog'])->name('blog.view');
    Route::post('{id}', [CommentController::class,'addComment'])->name('blog.view.comment');
});

// 404 fallback
Route::fallback(function() {
    return redirect()->route('blog');
});
