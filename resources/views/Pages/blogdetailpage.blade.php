@extends('NavBar.main')
@section('title', $blog->title)
@section('content')
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-md-10 col-lg-8">
                <a href="{{ route('blogs.index') }}" class="text-decoration-none text-secondary">&larr; Back to blogs</a>

                <article class="mt-3 p-4 rounded-4 border bg-white shadow-sm">
                    @if ($blog->category)
                        <span class="badge rounded-pill mb-3" style="background-color: #eef0ff; color: #5b5bd6;">
                            {{ $blog->category }}
                        </span>
                    @endif

                    <h1 class="fw-bold">{{ $blog->title }}</h1>

                    @if ($blog->description)
                        <p class="text-secondary">{{ $blog->description }}</p>
                    @endif

                    <p class="text-body-secondary small">
                        {{ $blog->user->name }} · {{ $blog->created_at?->format('M d, Y') }}
                    </p>

                    @if ($selectedTags)
                        <div class="mb-3">
                            @foreach ($selectedTags as $tagId => $tag)
                                <a href="{{ route('blogs.index', ['tag' => $tagId]) }}" class="badge rounded-pill bg-light text-dark border text-decoration-none me-1">
                                    {{ $tag }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <hr>

                    <div class="blog-body">
                        {!! $blog->body !!}
                    </div>
                </article>

                @if (session('success'))
                    <div class="alert alert-success mt-3" role="status">{{ session('success') }}</div>
                @endif

                <section class="mt-4" aria-labelledby="comments-heading">
                    <h2 id="comments-heading" class="h4 fw-bold">Comments ({{ $blog->comments->count() }})</h2>

                    @forelse ($blog->comments as $comment)
                        <article class="border rounded-3 bg-white p-3 mb-2">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <strong>{{ $comment->user->name }}</strong>
                                    <small class="text-muted ms-2">{{ $comment->created_at->diffForHumans() }}</small>
                                </div>
                                <button
                                    type="button"
                                    class="btn btn-link text-danger text-decoration-none p-0"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-action="{{ route('blogs.comments.destroy', [$blog, $comment]) }}"
                                    data-title="Delete comment?"
                                    data-message="This comment will be permanently deleted. This cannot be undone."
                                    data-confirm="Delete forever"
                                >
                                    Delete
                                </button>
                            </div>
                            <p class="mb-0 mt-2 text-break">{{ $comment->body }}</p>
                        </article>
                    @empty
                        <p class="text-muted">No comments yet.</p>
                    @endforelse

                    <form action="{{ route('blogs.comments.store', $blog) }}" method="POST" class="border rounded-3 bg-white p-3 mt-3">
                        @csrf
                        <div class="mb-3">
                            <label for="commentUser" class="form-label">Comment as</label>
                            <select class="form-select @error('user_id') is-invalid @enderror" id="commentUser" name="user_id" required>
                                <option value="" disabled @selected(old('user_id') === null)>Choose a user...</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="commentBody" class="form-label">Comment</label>
                            <textarea
                                class="form-control @error('body') is-invalid @enderror"
                                id="commentBody"
                                name="body"
                                rows="3"
                                maxlength="1000"
                                placeholder="Write a comment..."
                                required
                            >{{ old('body') }}</textarea>
                            @error('body')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn" style="background-color: #888df0; color: white;">Post comment</button>
                    </form>
                </section>
            </div>
        </div>
    </div>
    <x-delete-modal />
@endsection
