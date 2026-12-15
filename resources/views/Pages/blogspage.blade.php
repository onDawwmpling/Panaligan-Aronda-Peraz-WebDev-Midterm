@extends('NavBar.main')
@section('title', 'Blogs')
@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="fw-bold mb-0">Blogs</h1>
            <a href="{{ route('blogs.create') }}" class="btn glass-button px-4">New blog</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show flash-message" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('blogs.index') }}" method="GET" class="row g-2 align-items-center mb-4">
            <div class="col-sm-12 col-md-4 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input
                        type="text"
                        class="form-control"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search title"
                    >
                </div>
            </div>
            <div class="col-sm-12 col-md-2 col-lg-2">
                <select class="form-select" name="user_id">
                    <option value="">All authors</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-12 col-md-2 col-lg-2">
                <select class="form-select" name="category">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') == $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-12 col-md-2 col-lg-2">
                <select class="form-select" name="tag">
                    <option value="">All tags</option>
                    @foreach ($tags as $tagId => $tagName)
                        <option value="{{ $tagId }}" @selected(request('tag') == $tagId)>
                            {{ $tagName }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-12 col-md-2 col-lg-2 d-flex align-items-center gap-2">
                <button type="submit" class="btn glass-button flex-grow-1">Filter</button>
            </div>
        </form>

        <div class="row row-cols-1 row-cols-md-3 g-3 mb-3">
            @forelse ($blogs as $blog)
                <div class="col">
                    <div class="card rounded-2 h-100">
                        <div class="card-body d-flex flex-column">
                            <div>
                                @if ($blog->category)
                                    <span class="badge rounded-pill mb-2" style="background-color: #eef0ff; color: #5b5bd6;">
                                        {{ $blog->category }}
                                    </span>
                                @endif
                                <h5 class="card-title fw-bold">
                                    <a href="{{ route('blogs.show', $blog) }}" class="text-dark text-decoration-none">
                                        {{ $blog->title }}
                                    </a>
                                </h5>
                                @if ($blog->description)
                                    <h6 class="card-subtitle mb-3 text-body-secondary">
                                        {{ \Illuminate\Support\Str::limit($blog->description, 90) }}
                                    </h6>
                                @endif
                            </div>
                            <div class="mt-auto">
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="card-text text-body-secondary small mb-0">
                                        {{ $blog->user->name }} · {{ $blog->created_at?->format('M d, Y') }}
                                    </p>
                                    <div>
                                        <a href="{{ route('blogs.edit', $blog) }}" class="card-link text-decoration-none">Edit</a>
                                        <button
                                            type="button"
                                            class="btn btn-link card-link text-danger text-decoration-none p-0 align-baseline"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-action="{{ route('blogs.destroy', $blog) }}"
                                            data-title="Delete blog?"
                                            data-message="{{ $blog->title }} will be moved to Trash. You can restore it later."
                                            data-confirm="Delete"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted py-4">No blogs found</p>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">{{ $blogs->total() }} {{ \Illuminate\Support\Str::plural('blog', $blogs->total()) }}</small>
            <div class="flex-grow-1 ms-3">{{ $blogs->links('pagination::bootstrap-5') }}</div>
        </div>

        <x-delete-modal />

        <script>
            setTimeout(() => {
                document.querySelectorAll('.flash-message').forEach(message => message.remove());
            }, 4000);
        </script>
    </div>
@endsection