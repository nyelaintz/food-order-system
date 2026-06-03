<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', '') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5ede3;
            font-family: 'Segoe UI', sans-serif;
        }
        .sidebar {
            width: 230px;
            min-height: 100vh;
            background-color: #3e2010;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
        }
        .sidebar .brand {
            font-size: 1.2rem;
            font-weight: 700;
            color: #f5ede3;
            padding: 22px 20px;
            border-bottom: 1px solid #5c3d2e;
            display: block;
        }
        .sidebar .nav-link {
            color: #c9a882;
            padding: 11px 20px;
            font-size: 0.88rem;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #5c3d2e;
            color: #fff;
        }
        .sidebar .nav-link i {
            margin-right: 8px;
            font-size: 1rem;
        }
        .topbar {
            margin-left: 230px;
            background-color: #fffaf5;
            border-bottom: 1px solid #e8d5c0;
            padding: 11px 24px;
            position: sticky;
            top: 0;
            z-index: 99;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .main-content {
            margin-left: 230px;
            padding: 28px;
            min-height: 100vh;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <span class="brand">senasena</span>
    <nav class="mt-2 nav flex-column">
        <a href="{{ route('dashboard') }}"
            class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('users.index') }}"
            class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Users
        </a>
        <a href="{{ route('orders.index') }}"
            class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
            <i class="bi bi-bag"></i> Food Orders
        </a>
        <a href="{{ route('profile.edit') }}"
            class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> My Profile
        </a>
    </nav>
</div>

<div class="topbar">
    <span style="font-size:0.82rem; color:#a08070;">
        {{ now()->format('l, F j, Y') }}
    </span>
    <div class="gap-3 d-flex align-items-center">
        <span style="font-size:0.88rem; font-weight:600; color:#3e2010;">
            {{ auth()->user()->name }}
        </span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-white btn btn-sm"
                style="background-color:#6b3a1f; border:none; border-radius:8px; font-size:0.8rem;">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</div>

<div class="main-content">
    {{ $slot }}
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    toastr.options = {
        positionClass: 'toast-top-right',
        timeOut: 3000,
        progressBar: true,
        closeButton: true,
    };

    @if(session('success'))
        toastr.success("{{ session('success') }}");
    @endif

    @if(session('error'))
        toastr.error("{{ session('error') }}");
    @endif
</script>

</body>
</html>
