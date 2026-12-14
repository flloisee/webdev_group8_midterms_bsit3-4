<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use App\Models\Status;
use Exception;
use Illuminate\Http\Request;

class BlogEditUser extends Controller
{
    public function index($id) {
        $user = BlogUser::findOrFail($id);
        $statuses = Status::all();
        return view('blog.edit-user', compact('user', 'statuses'));
    }

    public function editUser(Request $req, $id) {
        $blogUser = BlogUser::findOrFail($id);
        $blogUser->update($req->validate([
            'name' => 'required|string|max:45',
            'email' => 'required|string|max:45|unique:blog_users,email,'.$blogUser->id,
            'status' => 'nullable|integer'
        ]));

        return redirect()->route('blogsUserList')->with('status', 'User successfully updated.');
    }
}
