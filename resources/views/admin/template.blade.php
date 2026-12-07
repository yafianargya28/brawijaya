<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="api-token" content="{{ session('api_token') }}">

    <title>
    @yield('title', 'Admin Dashboard') | Brawijaya Hospital</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('DataTables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('DataTables/toastr.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('DataTables/toastr.min.js') }}"></script>

    <script>
        const API_TOKEN = "{{ session('api_token') }}";
    </script>

    <style>
        body {
            background: #f6f4f9;
            font-family: Arial, sans-serif;
            color: #34313b;
            margin: 0;
        }

        .admin-sidebar {
            width: 255px;
            background: linear-gradient(180deg, #7028a5, #512078);
            color: white;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            z-index: 1000;
        }

        .sidebar-brand {
            text-align: center;
            padding: 10px 5px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 25px;
        }

        .sidebar-brand i {
            font-size: 38px;
            display: block;
            margin-bottom: 8px;
        }

        .sidebar-brand h4 {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .sidebar-brand small {
            color: #e2c9f2;
            font-size: 12px;
        }

        .sidebar-title {
            color: #d9c1e9;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .admin-sidebar .nav-link {
            color: #eee1f7;
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.3s;
            font-size: 14px;
        }

        .admin-sidebar .nav-link i {
            font-size: 19px;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: white;
            color: #7028a5;
        }

        .sidebar-logout {
            position: absolute;
            bottom: 25px;
            left: 15px;
            right: 15px;
        }

        .sidebar-logout a {
            border-radius: 9px;
            padding: 11px;
        }

        .admin-content {
            margin-left: 255px;
            padding: 25px 30px;
            min-height: 100vh;
        }

        .admin-navbar {
            background: white;
            padding: 18px 25px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .admin-navbar h5 {
            font-weight: bold;
            margin: 0;
            color: #7028a5;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            background: #f1e5fa;
            color: #7028a5;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 18px;
        }

        .card {
            border-radius: 12px;
        }

        .alert {
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
                padding: 15px;
            }

            .sidebar-brand {
                padding-bottom: 15px;
                margin-bottom: 15px;
            }

            .sidebar-brand i {
                font-size: 30px;
            }

            .admin-sidebar .nav {
                display: flex;
                flex-direction: row;
                flex-wrap: wrap;
            }

            .admin-sidebar .nav-link {
                padding: 10px;
                margin-right: 5px;
                font-size: 12px;
            }

            .sidebar-title {
                display: none;
            }

            .sidebar-logout {
                position: static;
                margin-top: 10px;
            }

            .admin-content {
                margin-left: 0;
                padding: 15px;
            }

            .admin-navbar {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="admin-sidebar shadow">

        <div class="sidebar-brand">
            <i class="bi bi-hospital"></i>
            <h4>BRAWIJAYA</h4>
            <small>HOSPITAL ADMIN PANEL</small>
        </div>

        <div class="sidebar-title">
            MENU UTAMA
        </div>

        <ul class="nav flex-column">

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}"
                    href="{{ route('admin.home') }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}"
                    href="{{ route('admin.projects.index') }}">
                    <i class="bi bi-folder-fill"></i>
                    <span>Projects</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                    href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Users</span>
                </a>
            </li>

        </ul>
        <div class="sidebar-logout">
            <a href="{{ route('logout') }}"
                class="btn btn-danger btn-sm w-100">
                <i class="bi bi-box-arrow-right me-2"></i>
                Logout
            </a>
        </div>

    </div>
    <div class="admin-content">
        <div class="admin-navbar">
            <div>
                <h5>
                    <i class="bi bi-speedometer2 me-2"></i>
                    Admin Dashboard
                </h5>
                <small class="text-muted">
                    Brawijaya Hospital Management System
                </small>
            </div>

            <div class="admin-profile">
                <div class="admin-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <div> {{ Auth::user()->name }} </div>
                    <small class="text-muted">Administrator</small>
                </div>
            </div>

        </div>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm"
                role="alert">

                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button class="btn-close" type="button"
                    data-bs-dismiss="alert" aria-label="Close">
                </button>
            </div>
        @endif
        @yield('content')

    </div>

    @stack('scripts')

</body>
</html>
