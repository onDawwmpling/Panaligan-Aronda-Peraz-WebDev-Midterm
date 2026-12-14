@extends('NavBar.main')
@php
    $isEdit = isset($blog);
@endphp
@section('title', $isEdit ? 'Edit blog' : 'New blog')
@section('content')
    <link rel="stylesheet" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <style>
        .trix-button-group--file-tools { display: none !important; }
        trix-editor { min-height: 200px; }
    </style>

    <div class="container">
        <h1 class="fw-bold">{{ $isEdit ? 'Edit blog' : 'Create a New Blog' }}</h1>
        <form action="{{ $isEdit ? route('blogs.update', $blog) : route('blogs.store') }}" method="POST" class="row">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif
            <div class="form-group col-sm-12 col-md-6 col-lg-6 mb-3">
                <label for="blogAuthor">Author</label>
                <select class="form-select" id="blogAuthor" name="user_id" required>
                    <option value="" selected disabled>Choose an author...</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('user_id', $blog->user_id ?? '') == $user->id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group col-sm-12 col-md-6 col-lg-6  mb-3">
                <label for="blogCategory">Category</label>
                <select class="form-select" id="blogCategory" name="category">
                    <option value="" @selected(old('category', $blog->category ?? '') === '')>No category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(old('category', $blog->category ?? '') === $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
                @error('category')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="blogTitle" class="form-label">Title</label>
                <input type="text" class="form-control" id="blogTitle" name="title" value="{{ old('title', $blog->title ?? '') }}" maxlength="255" required>
                @error('title')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="blogDesc" class="form-label">Description</label>
                <input type="text" class="form-control" id="blogDesc" name="description" value="{{ old('description', $blog->description ?? '') }}" maxlength="255">
                @error('description')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label class="form-label d-block">Tags</label>
                @foreach ($tags as $tagId => $tagName)
                    <div class="form-check form-check-inline">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="tags[]"
                            id="tag{{ $tagId }}"
                            value="{{ $tagId }}"
                            @checked(in_array($tagId, array_map('intval', old('tags', $selectedTags ?? []) ?: []), true))
                        >
                        <label class="form-check-label" for="tag{{ $tagId }}">{{ $tagName }}</label>
                    </div>
                @endforeach
                @error('tags')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
                @error('tags.*')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-4">
                <label for="blogBody" class="form-label">Body</label>
                <input id="blogBody" type="hidden" name="body" value="{{ old('body', $blog->body ?? '') }}">
                <trix-editor input="blogBody" class="form-control" placeholder="Write here..."></trix-editor>
                @error('body')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group text-center mb-3">
                <button type="submit" class="btn glass-button px-4" style="font-size: large">
                    {{ $isEdit ? 'Save changes' : 'Publish Blog' }}
                </button>
            </div>
        </form>
    </div>
@endsection
