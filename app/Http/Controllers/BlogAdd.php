<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BlogAdd extends Controller
{
    public function index() {
        $blogUsers = DB::table('blog_users')->get();
        $success_status = null;
        return view('blog.add-blog', compact('blogUsers', 'success_status'));
    }

    public function addBlog(Request $req) {
        //dd($req->input("blogUser"));
        //dd($req);
        if ($req->input("blogUser") == "0" || $req->isNotFilled("blogTitle") || $req->isNotFilled("blogDesc")) {
            $success_status = "failed";
            $blogUsers = DB::table('blog_users')->get();
            return view('blog.add-blog', compact('blogUsers', 'success_status'));
        } 

        try {
            DB::table('blogs')->insert([
                'user_id' => $req->input("blogUser"),
                'title' => $req->input("blogTitle"),
                'description' => $req->input("blogDesc"),
                'body' => $req->input("blogBody"),
            ]);
        } catch (Exception $e) {
            Log::error("A database error has occured.");
        }

        $success_status = "success";
        $blogUsers = DB::table('blog_users')->get();
        return view('blog.add-blog', compact('blogUsers', 'success_status'));
    
    }
}
