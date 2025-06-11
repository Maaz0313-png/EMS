<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <style>
        .navbar-brand {
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ route('events.index') }}">
                    <i class="bi bi-calendar-check me-2"></i>
                    {{ config('app.name', 'Laravel') }}
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <!-- Navigation Links -->
                    <ul class="navbar-nav me-auto">
                        @auth
                            <li class="nav-item">
                                <a href="{{ route('events.index') }}" class="nav-link">
                                    <i class="bi bi-calendar-event me-1"></i>
                                    Events
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('events.create') }}" class="nav-link">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Create Event
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('tickets.index') }}" class="nav-link">
                                    <i class="bi bi-ticket-perforated me-1"></i>
                                    My Tickets
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('orders.index') }}" class="nav-link">
                                    <i class="bi bi-bag me-1"></i>
                                    My Orders
                                </a>
                            </li>
                            @if (Auth::check() && Auth::user()->role === 'admin')
                                <li class="nav-item">
                                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                                        <i class="bi bi-shield-lock me-1"></i>
                                        Admin
                                    </a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item">
                                <a href="{{ route('events.index') }}" class="nav-link">
                                    <i class="bi bi-calendar-event me-1"></i>
                                    Browse Events
                                </a>
                            </li>
                        @endauth
                    </ul>

                    <!-- Authentication Links -->
                    <ul class="navbar-nav">
                        @guest
                            <li class="nav-item me-2">
                                <a href="{{ route('login') }}" class="btn btn-outline-primary">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>
                                    Login
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('register') }}" class="btn btn-primary">
                                    <i class="bi bi-person-plus me-1"></i>
                                    Register
                                </a>
                            </li>
                        @else
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle me-1"></i>
                                    {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="bi bi-box-arrow-right me-2"></i>
                                                Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-dark text-light py-4 mt-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="fw-bold">
                            <i class="bi bi-calendar-check me-2"></i>
                            {{ config('app.name', 'Laravel') }}
                        </h5>
                        <p class="mb-0">Your premier event management platform. Create, discover, and attend amazing
                            events.</p>
                    </div>
                    <div class="col-md-3">
                        <h6 class="fw-bold">Quick Links</h6>
                        <ul class="list-unstyled">
                            <li><a href="{{ route('events.index') }}" class="text-light text-decoration-none">
                                    <i class="bi bi-calendar-event me-1"></i>Browse Events</a></li>
                            @auth
                                <li><a href="{{ route('events.create') }}" class="text-light text-decoration-none">
                                        <i class="bi bi-plus-circle me-1"></i>Create Event</a></li>
                                <li><a href="{{ route('tickets.index') }}" class="text-light text-decoration-none">
                                        <i class="bi bi-ticket-perforated me-1"></i>My Tickets</a></li>
                            @endauth
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <h6 class="fw-bold">Connect</h6>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-light fs-5"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="text-light fs-5"><i class="bi bi-twitter"></i></a>
                            <a href="#" class="text-light fs-5"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="text-light fs-5"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <hr class="my-3">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <small>&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights
                            reserved.</small>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <small>
                            <a href="{{ route('privacy') }}" class="text-light text-decoration-none me-3">Privacy
                                Policy</a>
                            <a href="{{ route('terms') }}" class="text-light text-decoration-none">Terms of
                                Service</a>
                        </small>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
    </script>
</body>

</html>
