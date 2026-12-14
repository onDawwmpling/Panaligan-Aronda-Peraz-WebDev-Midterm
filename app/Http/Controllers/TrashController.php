<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TrashController extends Controller
{
    public function index(): View
    {
        $users = User::onlyTrashed()->latest('deleted_at')->get();
        $blogs = Blog::onlyTrashed()->with('user')->latest('deleted_at')->get();

        return view('Pages.trashpage', compact('users', 'blogs'));
    }

    public function restoreUser(int $user): RedirectResponse
    {
        User::onlyTrashed()->findOrFail($user)->restore();

        return redirect()->route('trash.index')->with('success', 'User restored');
    }

    public function forceDeleteUser(int $user): RedirectResponse
    {
        User::onlyTrashed()->findOrFail($user)->forceDelete();

        return redirect()->route('trash.index')->with('success', 'User and their blogs permanently deleted');
    }

    public function restoreBlog(int $blog): RedirectResponse
    {
        Blog::onlyTrashed()->findOrFail($blog)->restore();

        return redirect()->route('trash.index')->with('success', 'Blog restored');
    }

    public function forceDeleteBlog(int $blog): RedirectResponse
    {
        Blog::onlyTrashed()->findOrFail($blog)->forceDelete();

        return redirect()->route('trash.index')->with('success', 'Blog permanently deleted');
    }
}
