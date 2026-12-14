<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    public function store(Request $request, Blog $blog): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')->whereNull('deleted_at')],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $blog->comments()->create($validated);

        return redirect()->route('blogs.show', $blog)->with('success', 'Comment posted');
    }

    public function destroy(Blog $blog, Comment $comment): RedirectResponse
    {
        abort_unless($comment->blog_id === $blog->id, 404);

        $comment->delete();

        return redirect()->route('blogs.show', $blog)->with('success', 'Comment deleted');
    }
}
