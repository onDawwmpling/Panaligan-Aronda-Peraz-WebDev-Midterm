@extends('NavBar.main')
@section('title', 'Trash')
@section('content')
    <div class="container">
        <h1 class="fw-bold mb-3">Trash</h1>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="status">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <section class="mb-4" aria-labelledby="trash-users-heading">
            <h2 id="trash-users-heading" class="h4 fw-bold">Users</h2>
            @forelse ($users as $user)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom py-3">
                    <div>
                        <strong>{{ $user->name }}</strong>
                        <small class="text-muted ms-2">deleted {{ $user->deleted_at->diffForHumans() }}</small>
                    </div>
                    <div class="d-flex gap-3">
                        <form action="{{ route('trash.users.restore', $user->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-link text-success text-decoration-none p-0">Restore</button>
                        </form>
                        <button
                            type="button"
                            class="btn btn-link text-danger text-decoration-none p-0"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteModal"
                            data-action="{{ route('trash.users.force', $user->id) }}"
                            data-title="Delete user forever?"
                            data-message="{{ $user->name }} and all their blogs and comments will be permanently deleted. This cannot be undone."
                            data-confirm="Delete forever"
                        >
                            Delete forever
                        </button>
                    </div>
                </div>
            @empty
                <p class="text-muted">No deleted users.</p>
            @endforelse
        </section>

        <section aria-labelledby="trash-blogs-heading">
            <h2 id="trash-blogs-heading" class="h4 fw-bold">Blogs</h2>
            @forelse ($blogs as $blog)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom py-3">
                    <div>
                        <strong>{{ $blog->title }}</strong>
                        <small class="text-muted ms-2">
                            by {{ $blog->user?->name ?? 'Deleted user' }} · deleted {{ $blog->deleted_at->diffForHumans() }}
                        </small>
                    </div>
                    <div class="d-flex gap-3">
                        <form action="{{ route('trash.blogs.restore', $blog->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-link text-success text-decoration-none p-0">Restore</button>
                        </form>
                        <button
                            type="button"
                            class="btn btn-link text-danger text-decoration-none p-0"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteModal"
                            data-action="{{ route('trash.blogs.force', $blog->id) }}"
                            data-title="Delete blog forever?"
                            data-message="{{ $blog->title }} and its comments will be permanently deleted. This cannot be undone."
                            data-confirm="Delete forever"
                        >
                            Delete forever
                        </button>
                    </div>
                </div>
            @empty
                <p class="text-muted">No deleted blogs.</p>
            @endforelse
        </section>
    </div>

    <x-delete-modal />
@endsection
