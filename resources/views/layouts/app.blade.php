<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'VehicleMarket')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .navbar-brand { font-weight: bold; color: #0d6efd !important; }
        .vehicle-card img { height: 200px; object-fit: cover; }
        .badge-active { background: #198754; }
        .badge-inactive { background: #6c757d; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('vehicles.index') }}">🚗 VehicleMarket</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                @auth
                    {{-- show greeting from cookie if available --}}
                    @if(request()->cookie('user_name'))
                        <li class="nav-item">
                            <span class="nav-link text-warning">👋 Hi, {{ request()->cookie('user_name') }}</span>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('vehicles.create') }}">+ Post Vehicle</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('my.vehicles') }}">My Posts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('my.favorites') }}">❤ Favorites</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('messages.inbox') }}">📬 Inbox</a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link text-white">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Register</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    {{-- flash messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- show last login time from cookie --}}
    @auth
        @if(request()->cookie('last_login'))
            <div class="alert alert-light py-1 small">
                Last login: {{ request()->cookie('last_login') }}
            </div>
        @endif
    @endauth

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
