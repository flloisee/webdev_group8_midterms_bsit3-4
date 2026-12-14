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
}
