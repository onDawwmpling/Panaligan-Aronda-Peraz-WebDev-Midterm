@extends('NavBar.main')
@section('title', 'Users')
@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="fw-bold mb-0">Users</h1>
            <a href="{{ route('users.create') }}" class="btn glass-button px-4">Add user</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show flash-message" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show flash-message" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('users.index') }}" method="GET" class="row g-2 align-items-center mb-4">
            <div class="col-sm-12 col-md-6 col-lg-7">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input
                        type="text"
                        class="form-control"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search name or email"
                    >
                </div>
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3">
                <select class="form-select" name="status_id">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->id }}" @selected(request('status_id') == $status->id)>
                            {{ $status->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-12 col-md-3 col-lg-2 d-flex align-items-center gap-2">
                <button type="submit" class="btn glass-button flex-grow-1">Filter</button>
                <a href="{{ route('users.index') }}" class="btn btn-link text-decoration-none text-secondary px-2">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col" style="width: 24%;">Name</th>
                        <th scope="col" style="width: 32%;">Email</th>
                        <th scope="col" style="width: 14%;">Status</th>
                        <th scope="col" style="width: 14%;">Blogs</th>
                        <th scope="col" class="text-end" style="width: 16%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <x-status-badge :status="$user->status" />
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info-emphasis rounded-pill fw-normal px-2 py-1">
                                    {{ $user->blogs_count }} {{ \Illuminate\Support\Str::plural('post', $user->blogs_count) }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('users.edit', $user) }}" class="text-primary text-decoration-none me-3">Edit</a>
                                <button
                                    type="button"
                                    class="btn btn-link text-danger text-decoration-none p-0 align-baseline"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-action="{{ route('users.destroy', $user) }}"
                                    data-title="Delete user?"
                                    data-message="{{ $user->name }} will be moved to Trash. You can restore it later."
                                    data-confirm="Delete"
                                >
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No users found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-2">
            <small class="text-muted">
                {{ $users->total() }} {{ \Illuminate\Support\Str::plural('user', $users->total()) }}@if ($selectedStatus), status: {{ $selectedStatus->name }}@endif
            </small>
            <div>
                {{ $users->links() }}
            </div>
        </div>
    </div>

    <x-delete-modal />

    <script>
        setTimeout(() => {
            document.querySelectorAll('.flash-message').forEach(message => message.remove());
        }, 4000);
    </script>
@endsection
