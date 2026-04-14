<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | {{ config('app.name') }}</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-width: 260px;
            --admin-blue: #0d6efd;
            --admin-dark: #212529;
            --admin-light-bg: #f8f9fa;
        }

        body {
            background-color: var(--admin-light-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background-color: var(--admin-dark);
            color: white;
            padding-top: 1.5rem;
            transition: all 0.3s;
            z-index: 1000;
        }
        #sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 0.8rem 1.5rem;
            margin: 0.2rem 1rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            transition: 0.2s;
        }
        #sidebar .nav-link i {
            margin-right: 12px;
            font-size: 1.1rem;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            color: white;
            background-color: var(--admin-blue);
        }
        #sidebar .navbar-brand {
            padding: 0 1.5rem 2rem;
            display: block;
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
        }

        /* Main Content */
        #main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
        }

        /* Topbar */
        .admin-topbar {
            background: white;
            padding: 0.8rem 2rem;
            border-bottom: 1px solid #dee2e6;
            margin-left: var(--sidebar-width);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
            #main-content, .admin-topbar { margin-left: 0; }
            #sidebar.active { margin-left: 0; }
        }

        .card-stat {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .card-stat:hover { transform: translateY(-5px); }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <nav id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand">
            <i class="bi bi-briefcase-fill me-2"></i>JobPortal <small class="fw-normal" style="font-size: 0.7rem;">Admin</small>
        </a>
        <div class="nav flex-column">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.jobs.index') }}" class="nav-link {{ request()->routeIs('admin.jobs.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Manage Jobs
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Manage Users
            </a>
            <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap"></i> Categories
            </a>
            <hr class="mx-3 opacity-25">
            <a href="{{ route('admin.settings') }}" class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Settings
            </a>
            <a href="{{ route('home') }}" class="nav-link mt-5">
                <i class="bi bi-box-arrow-left"></i> View Site
            </a>
        </div>
    </nav>

    <!-- Topbar -->
    <div class="admin-topbar">
        <button class="btn btn-light d-md-none" id="toggleSidebar">
            <i class="bi bi-list"></i>
        </button>
        <div class="h5 m-0 fw-bold">@yield('page_title')</div>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
                <div class="bg-primary text-white rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">A</div>
                <span class="d-none d-md-inline">Administrator</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i> Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div id="main-content">
        @yield('content')
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('toggleSidebar')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>
