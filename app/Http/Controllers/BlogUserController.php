<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use App\Models\Status;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;

class BlogUserController extends Controller
{
    public function showUserList(Request $req) {
        /* dd($req); */
        $blogUsers = BlogUser::withCount('blog')->with('statusInfo')
        ->when($req->q, fn ($query, $term) => $query->whereAny(['name', 'email'], 'like', "%{$term}%"))
        ->when($req->status_id, fn ($query, $status) => $status === "no_status" 
        ? $query->whereNull('status')
        : $query->where('status', $status))
        ->get(); // I hate this kinda
        $success_status = null;
        $statuses = Status::all();

        //dd($statuses);
        return view('blog.user-list', compact('blogUsers', 'success_status', 'statuses'));
    }

    public function showEditUser($id) {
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

    public function showCreateUser() {
        $statuses = Status::all();
        /* dd($statuses); */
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


    public function deleteUser($id)
    {
        $user = BlogUser::findOrFail($id);
        $user->delete();

        return redirect()->route('blogsUserList')
            ->with('status', 'User moved to Trash.');
    }

    public function restoreUser($id)
    {
        $user = BlogUser::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('trash.index')
            ->with('success', 'User restored successfully.');
    }

    public function forceDeleteUser($id)
    {
        $user = BlogUser::withTrashed()->findOrFail($id);

        \App\Models\Blog::withTrashed()
            ->where('user_id', $user->id)
            ->get()
            ->each(fn ($blog) => $blog->forceDelete());

        $user->forceDelete();

        return redirect()->route('trash.index')
            ->with('success', 'User and their blogs permanently deleted.');
    }

}
