<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogEditUser extends Controller
{
    public function index() {
        return view('blog.edit-user');
    }

    public function editUser(Request $req) {
        //dd($req);
        return view('blog.edit-user');
    }
}
