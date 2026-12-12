<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BlogUserList extends Controller
{
    public function index() {
        $blogUsers = BlogUser::withCount('blog')->get();
        $success_status = null;
        //dd($blogUsers);
        return view('blog.user-list', compact('blogUsers', 'success_status'));
    }

    public function addUser(Request $req) {
        //dd($req);
        //dd($req->isNotFilled("blogUserName"));

        $success_status = null;
        $blogUsers = BlogUser::withCount('blog')->get();
        if ($req->isNotFilled("blogUserName")) {
            $success_status = "failed";
            return view('blog.user-list', compact('blogUsers', 'success_status', 'blogUsers'));    
        } else {
            try {
                DB::table('blog_users')->insert([
                    'name' => $req->input('blogUserName'),
                    'email' => $req->input('blogUserEmail')
                ]);
            } catch (Exception $e) {
                Log::error('A database insertion error has occured.');
                $success_status = "failed";
                return view('blog.user-list', compact('blogUsers', 'success_status', 'blogUsers'));    
            }
            $success_status = "success";
            } // flag{Y0_75_W0rK5}
        
        return view('blog.user-list', compact('blogUsers', 'success_status', 'blogUsers'));

    }
}
