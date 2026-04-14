<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Search | {{ config('app.name') }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Noto Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --app-blue: #2557a7;
            --app-grey-bg: #f3f3f3;
            --app-text-dark: #2d2d2d;
            --app-text-muted: #595959;
            --app-border: #d4d2d0;
        }

        body {
            font-family: 'Noto Sans', sans-serif;
            background-color: #fff;
            color: var(--app-text-dark);
        }

        /* Navbar Styling */
        .navbar {
            border-bottom: 1px solid var(--app-border);
            padding: 0.5rem 1rem;
        }
        .navbar-brand {
            font-weight: 700;
            color: var(--app-blue) !important;
            font-size: 1.5rem;
        }
        .nav-link {
            color: var(--app-text-dark) !important;
            font-weight: 400;
            margin-right: 1rem;
        }
        .nav-link:hover {
            border-bottom: 2px solid var(--app-blue);
        }
        .nav-link.active {
            font-weight: 700;
            border-bottom: 2px solid var(--app-blue);
        }
        .btn-signin {
            color: var(--app-blue);
            font-weight: 700;
            text-decoration: none;
            padding: 0.5rem 1rem;
        }
        .btn-signin:hover {
            background-color: rgba(37, 87, 167, 0.1);
            border-radius: 8px;
        }
        .divider {
            height: 24px;
            width: 1px;
            background-color: var(--app-border);
            margin: 0 1rem;
            display: inline-block;
            vertical-align: middle;
        }

        /* Search Section */
        .search-container {
            padding: 3rem 0;
            border-bottom: 1px solid var(--app-border);
        }
        .input-group-text {
            background-color: transparent;
            border-right: none;
        }
        .form-control {
            border-left: none;
            padding: 0.75rem;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: var(--app-border);
        }
        .btn-find {
            background-color: var(--app-blue);
            color: white;
            font-weight: 700;
            padding: 0.75rem 2rem;
            border-radius: 8px;
        }
        .btn-find:hover {
            background-color: #1a3e7a;
            color: white;
        }

        /* Job Card Styling */
        .job-card {
            border: 1px solid var(--app-border);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            transition: box-shadow 0.2s;
            cursor: pointer;
        }
        .job-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .job-title {
            color: var(--app-blue);
            font-weight: 700;
            font-size: 1.25rem;
            text-decoration: none;
        }
        .job-title:hover {
            text-decoration: underline;
        }
        .company-name {
            color: var(--app-text-muted);
            font-weight: 400;
        }
        .job-meta {
            color: var(--app-text-muted);
            font-size: 0.9rem;
        }
        .salary-tag {
            background-color: #f3f3f3;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: 700;
            display: inline-block;
            margin-top: 0.5rem;
        }
        .posted-date {
            font-size: 0.8rem;
            color: var(--app-text-muted);
            margin-top: 1rem;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">{{ config('app.name') }}</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Find jobs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('companies') ? 'active' : '' }}" href="{{ route('companies') }}">Company reviews</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('salaries') ? 'active' : '' }}" href="{{ route('salaries') }}">Find salaries</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    @auth
                        <a href="{{ route('resume') }}" class="nav-link {{ request()->routeIs('resume') ? 'active' : '' }}">Upload resume</a>
                        
                        @if(Auth::user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="nav-link text-danger fw-bold">Admin Panel</a>
                        @endif

                        <div class="dropdown">
                            <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle fs-5 me-2"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="bi bi-person me-2"></i> Profile</a></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn-signin">Sign in</a>
                        <div class="divider"></div>
                        <a href="{{ route('register') }}" class="nav-link">Register</a>
                    @endauth
                    
                    <div class="divider"></div>
                    <a href="{{ route('resume') }}" class="nav-link {{ request()->routeIs('post-job') ? 'active' : '' }}">Employers / Post Job</a>
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
