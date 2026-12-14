<nav class="navbar m-3 rounded-4 navbar-expand navbar-dark glass-navbar fixed-top shadow-lg">
    <div class="container-fluid flex-wrap gap-2">
        <a class="navbar-brand" href="{{ route('users.index') }}">
            <img src="{{ asset('images/logo.png') }}" alt="" width="30" height="24" class="rounded-3 d-inline-block align-text-top">
            <b> Memeable Blogs </b>
        </a>
        <ul class="navbar-nav ms-auto flex-row flex-wrap gap-1 mb-0">
            <li class="nav-item">
                <a class="nav-link px-3 {{ request()->routeIs('users.*') ? 'active nav-link-current'  : '' }}" href="{{ route('users.index') }}"> Users</a>
            </li>
            <li class="nav-item">
                <a class="nav-link px-3 {{ request()->routeIs('blogs.index', 'blogs.show', 'blogs.edit') ? 'active nav-link-current' : '' }}" href="{{ route('blogs.index') }}"> Blogs</a>
            </li>
            <li class="nav-item">
                <a class="nav-link px-3 {{ request()->routeIs('blogs.create') ? 'active nav-link-current' : '' }}" href="{{ route('blogs.create') }}"> New Blog </a>
            </li>
            <li class="nav-item">
                <a class="nav-link px-3 {{ request()->routeIs('trash.*') ? 'active nav-link-current' : '' }}" href="{{ route('trash.index') }}"> Trash</a>
            </li>
        </ul>
    </div>
</nav>
