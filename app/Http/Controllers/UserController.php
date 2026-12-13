<?php

namespace App\Http\Controllers;

use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $statuses = Status::orderBy('name')->get();

        $query = User::with('status')->withCount('blogs');

        if ($request->filled('q')) {
            $search = strtolower(trim($request->input('q')));
            $query->where(function ($sub) use ($search) {
                $sub->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(email) LIKE ?', ["%{$search}%"]);
            });
        }

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->input('status_id'));
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        $selectedStatus = $request->filled('status_id')
            ? $statuses->firstWhere('id', (int) $request->input('status_id'))
            : null;

        return view('Pages.userspage', compact('users', 'statuses', 'selectedStatus'));
    }

    public function create()
    {
        $statuses = Status::orderBy('name')->get();

        return view('Pages.userform', compact('statuses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'status_id' => ['nullable', 'exists:statuses,id'],
        ], [
            'email.unique' => 'That email is already used.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'status_id' => $validated['status_id'] ?? null,
            'password' => Str::random(16),
        ]);

        return redirect()->route('users.index')->with('success', 'User saved');
    }

    public function edit(User $user)
    {
        $statuses = Status::orderBy('name')->get();

        return view('Pages.userform', compact('user', 'statuses'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'status_id' => ['nullable', 'exists:statuses,id'],
        ], [
            'email.unique' => 'That email is already used.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'status_id' => $validated['status_id'] ?? null,
        ]);

        return redirect()->route('users.index')->with('success', 'User updated');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User moved to trash');
    }
}
