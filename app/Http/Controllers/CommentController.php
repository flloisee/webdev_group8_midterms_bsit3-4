<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Comment;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CommentController extends Controller
{
    public function addComment(Request $request, int $id) {
        $validated = $request->validate([
            'author' => 'required|exists:blog_users,id',
            'message' => 'required|string|max:1000',
        ]);

        Blog::findOrFail($id);

        try {
            Comment::create([
                'user_id' => $validated['author'],
                'blog_id' => $id,
                'message' => $validated['message'],
            ]);
        }
        catch (Exception $e) {
            Log::error($e->getMessage());
            return back()->withInput()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Comment posted.');
    }
}
