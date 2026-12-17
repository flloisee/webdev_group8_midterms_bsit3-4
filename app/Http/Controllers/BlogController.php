<?php

namespace App\Http\Controllers;

use App\Enums\BlogCategory;
use App\Models\Blog;
use App\Models\BlogUser;
use App\Models\Comment;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    public function index(Request $request) {
        $authors = BlogUser::all();

        $blogs = Blog::with('blog_user')
            ->when($request->filled('q'), function ($query) use ($request) {
                return $query->where('title', 'like', '%'.$request->string('q').'%')
                    ->orWhere('description','like', '%'.$request->string('q').'%');
                })
            ->when($request->filled('author'), function ($query) use ( $request) {
                return $query->where('user_id', $request->input('author'))
                    ->whereNotNull('user_id');
                })
            ->when($request->filled('category'), function ($query) use ( $request) {
                return $query->where('category', $request->input('category'))
                    ->whereNotNull('category');
                })
            ->orderByDesc('created_at')
            ->paginate(9)
            ->withQueryString();
        return view('blog.blogs', compact('blogs', 'authors'));
    }


    public function addBlogView() {
        $blogUsers = BlogUser::all();
        return view('blog.add-blog', compact('blogUsers'));
    }

    public function addBlog(Request $request) {
        if ($request->input("blogUser") == "0" || $request->isNotFilled("blogTitle") || $request->isNotFilled("blogDesc")) {
            /* dd($request); */
            return redirect()->route('blog.create')->with('statusFail', 'Blog failed to post.');
        } 
        
        try {
            Blog::create([
                    'user_id' => $request->input("blogUser"),
                    'title' => $request->input("blogTitle"),
                    'description' => $request->input("blogDesc"),
                    'body' => $request->input("blogBody"),
                    'category' => $request->input('blogCategory') ?: null,
                    'tag' => implode(',',  (array) $request->input('blogTags')),
            ]);
        }   
        catch (Exception $e) {
            Log::error($e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }

        $success_status = "success";
        $blogs = Blog::all();
        return redirect()->route('blog', $blogs)->with('success', $success_status);
    }

    public function editBlogView(int $id) {
        $blogUsers = BlogUser::all();

        $blog = Blog::findOrFail($id);
        $success_status = null;
        return view('blog.edit-blog', compact('blogUsers', 'blog', 'success_status'));
    }

    public function editBlog(Request $request, int $id) {
        $validated = $request->validate([
            'blogUser' => 'required|exists:blog_users,id',
            'blogCategory' => ['nullable', Rule::enum(BlogCategory::class)],
            'blogTitle' => 'required|string|max:255',
            'blogDesc' => 'required|string|max:255',
            'blogBody' => 'nullable|string',
        ]);

        $oldBlog = Blog::findOrFail($id);
        $oldBlog->update([
            'user_id' => $validated['blogUser'],
            'category' => $validated['blogCategory'] ?? null,
            'title' => $validated['blogTitle'],
            'description' => $validated['blogDesc'],
            'body' => $validated['blogBody'] ?? null,
            'tag' => implode(',', (array) $request->input('blogTags', [])),
            ]);
        return redirect()->route('blog');
    }


    public function deleteBlog($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()->route('blog')
            ->with('success', 'Blog moved to Trash.');
    }

    public function restoreBlog($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $blog->restore();

        return redirect()->route('trash.index')
            ->with('success', 'Blog restored successfully.');
    }

    public function forceDeleteBlog($id)
    {
        $blog = Blog::withTrashed()->findOrFail($id);
        $blog->forceDelete();

        return redirect()->route('trash.index')
            ->with('success', 'Blog permanently deleted.');
    }

    public function viewBlog(int $blog_id) {
        $blog = Blog::with(['comments.author', 'blog_user'])->findOrFail($blog_id);
        $authors = BlogUser::all();
        return view('blog.view', compact('blog', 'authors'));
    }   

    public function forceDeleteBlogComment($blogId, $commentId) {
        Blog::findOrFail($blogId);
        $comment = Comment::where('blog_id', $blogId)->findOrFail($commentId);
        $comment->forceDelete();
        
        return back()->with('success', 'Comment deleted.');
    }
}
