<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use App\Models\Status;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;

class BlogCreateUser extends Controller
{
    public function index() {
        $statuses = Status::all();
        return view('blog.create-user', compact('statuses'));
    }

    public function addUser(Request $req) {
        try {
            BlogUser::create($req->validate([
                'name' => 'required|string|max:45',
                'email' => 'required|string|max:45|unique:blog_users,email',
                'status' => 'nullable|integer'
            ]));
        } catch (UniqueConstraintViolationException) {
            return back()->withInput()->withErrors(['email' => 'That email is already used.']);
        }

        return redirect()->route('blogsUserList')->with('status', 'User successfully created.');
    }
}
