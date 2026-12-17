<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogUser;

class TrashController extends Controller
{
    public function index()
    {
        $deletedUsers = BlogUser::onlyTrashed()
            ->latest('deleted_at')
            ->get();

        $deletedBlogs = Blog::onlyTrashed()
            ->with('blog_user')
            ->latest('deleted_at')
            ->get();

        return view('trash.index', compact('deletedUsers', 'deletedBlogs'));
    }
}
