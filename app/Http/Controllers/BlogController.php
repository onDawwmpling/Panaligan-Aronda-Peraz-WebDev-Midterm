<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogRequest;
use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $users = User::orderBy('name')->get();
        $categories = ['Lifestyle', 'Programming', 'Tips', 'IRL'];
        $query = Blog::with('user');

        if ($request->filled('q')) {
            $search = strtolower(trim($request->input('q')));
            $query->whereRaw('LOWER(title) LIKE ?', ["%{$search}%"]);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $blogs = $query->latest()->paginate(9)->withQueryString();

        return view('Pages.blogspage', compact('blogs', 'users', 'categories'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        $categories = ['Lifestyle', 'Programming', 'Tips', 'IRL'];
        $tags = [
            1 => '#sadge',
            2 => "#laugh'ed",
            3 => '#slay',
            4 => '#whut',
        ];

        return view('Pages.createpage', compact('users', 'categories', 'tags'));
    }

    public function edit(Blog $user)
    {
        $users = User::orderBy('name')->get();
        $blog = $user;
        $categories = ['Lifestyle', 'Programming', 'Tips', 'IRL'];
        $tags = [
            1 => '#sadge',
            2 => "#laugh'ed",
            3 => '#slay',
            4 => '#whut',
        ];
        $selectedTags = DB::table('blog_tag')
            ->where('blog_id', $blog->id)
            ->pluck('tag_id')
            ->map(fn ($tagId) => (int) $tagId)
            ->all();

        return view('Pages.createpage', compact('users', 'blog', 'categories', 'tags', 'selectedTags'));
    }

    public function show(Blog $blog)
    {
        $tagNames = [
            1 => '#sadge',
            2 => "#laugh'ed",
            3 => '#slay',
            4 => '#whut',
        ];
        $tagIds = DB::table('blog_tag')
            ->where('blog_id', $blog->id)
            ->pluck('tag_id')
            ->map(fn ($tagId) => (int) $tagId)
            ->all();
        $selectedTags = collect($tagIds)
            ->map(fn ($tagId) => $tagNames[$tagId] ?? null)
            ->filter()
            ->values()
            ->all();

        return view('Pages.blogdetailpage', compact('blog', 'selectedTags'));
    }

    public function store(BlogRequest $request)
    {
        $validated = $request->validated();

        $blog = Blog::create([
            'user_id' => $validated['user_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'category' => $validated['category'] ?? null,
            'body' => $this->cleanBody($validated['body']),
        ]);

        $this->syncTags($blog, $validated['tags'] ?? []);

        return redirect()->route('blogs.index')->with('success', 'Blog saved');
    }

    public function update(BlogRequest $request, Blog $user)
    {
        $validated = $request->validated();

        $user->update([
            'user_id' => $validated['user_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'category' => $validated['category'] ?? null,
            'body' => $this->cleanBody($validated['body']),
        ]);

        $this->syncTags($user, $validated['tags'] ?? []);

        return redirect()->route('blogs.index')->with('success', 'Blog updated');
    }

    public function destroy(Blog $user)
    {
        $user->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog moved to trash');
    }

    private function syncTags(Blog $blog, array $tagIds): void
    {
        DB::table('blog_tag')->where('blog_id', $blog->id)->delete();

        foreach ($tagIds as $tagId) {
            DB::table('blog_tag')->insert([
                'blog_id' => $blog->id,
                'tag_id' => $tagId,
            ]);
        }
    }

    private function cleanBody(string $body): string
    {
        return strip_tags($body, '<div><br><strong><em><del><a><h1><h2><h3><blockquote><ul><ol><li><pre>');
    }
}
