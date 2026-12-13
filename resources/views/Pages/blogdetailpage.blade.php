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
                            @foreach ($selectedTags as $tag)
                                <span class="badge rounded-pill bg-light text-dark border me-1">{{ $tag }}</span>
                            @endforeach
                        </div>
                    @endif

                    <hr>

                    <div class="blog-body">
                        {!! $blog->body !!}
                    </div>
                </article>
            </div>
        </div>
    </div>
@endsection
