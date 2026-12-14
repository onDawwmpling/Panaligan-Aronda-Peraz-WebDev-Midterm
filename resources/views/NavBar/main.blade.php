<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
    .glass-navbar {
    background-color: #6a4ebfcf;
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .navbar .nav-link {
        border: 1px solid transparent;
        border-radius: 0.85rem;
        transition: transform 0.2s ease, background-color 0.2s ease,
                    box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .navbar .nav-link-current {
        position: relative;
        z-index: 1;
        transform: scale(1);
        transform-origin: center;
        font-weight: bold;

        background: linear-gradient(
            135deg,
            rgba(255, 255, 255, 0.28),
            rgba(255, 255, 255, 0.08)
        );
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow:
            0 8px 24px rgba(0, 0, 0, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.35);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .btn.glass-button {
        color: #fff;
        background: #888df0;
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 0.85rem;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow:
            0 8px 24px rgba(0, 0, 0, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
        transition: background-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .btn.glass-button:hover {
        color: #fff;
        background: #5c63e8;
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-2px);
    }

    </style>
</head>
<body style="font-family:'Inter', sans-serif;">
    @include('NavBar.navbar')
    <div class="container-fluid px-5 pt-5 mt-5">
        @yield('content')
    </div>
</body>
</html>