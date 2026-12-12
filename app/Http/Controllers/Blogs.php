<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Blogs extends Controller
{
    public function index() {
        $blogs = Blog::with('blog_user')->get();
        //dd($blogs);
        return view('blog.blogs', compact('blogs'));
    }
}
