@extends('NavBar.main')
@php
    $isEdit = isset($user);
@endphp
@section('title', $isEdit ? 'Edit User' : 'Add User')
@section('content')
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-md-8 col-lg-6 shadow-sm p-4 rounded-4 border bg-white">
                <h1 class="fw-bold mb-4">{{ $isEdit ? 'Edit user' : 'Add user' }}</h1>

                <form action="{{ $isEdit ? route('users.update', $user) : route('users.store') }}" method="POST">
                    @csrf
                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="name" class="form-label text-secondary">Name</label>
                        <input
                            type="text"
                            class="form-control @error('name') is-invalid @enderror"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name ?? '') }}"
                            maxlength="255"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label text-secondary">Email</label>
                        <input
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email ?? '') }}"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="status_id" class="form-label text-secondary">Status</label>
                        <select
                            class="form-select @error('status_id') is-invalid @enderror"
                            id="status_id"
                            name="status_id"
                        >
                            <option value="">No status</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->id }}" @selected(old('status_id', $user->status_id ?? '') == $status->id)>
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('status_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <button type="submit" class="btn glass-button px-4">
                            {{ $isEdit ? 'Save changes' : 'Save user' }}
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-link text-decoration-none text-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
