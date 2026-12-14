<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use App\Models\Status;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BlogUserList extends Controller
{
    public function index(Request $req) {
        //dd($req);
        $blogUsers = BlogUser::withCount('blog')->with('statusInfo')
        ->when($req->q, fn ($query, $term) => $query->whereAny(['name', 'email'], 'like', "%{$term}%"))
        ->when($req->status_id, fn ($query, $status) => $status === "none" 
        ? $query->whereNull('status')
        : $query->where('status', $status))
        ->get(); // I hate this kinda
        $success_status = null;
        $statuses = Status::all();

        //dd($statuses);
        return view('blog.user-list', compact('blogUsers', 'success_status', 'statuses'));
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
