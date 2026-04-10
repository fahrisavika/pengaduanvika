<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #f4f6f9;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: #2f5d46;
            padding: 30px 20px;
            color: white;
            display: flex;
            flex-direction: column;
        }

        /* LOGO */
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-circle {
            width: 85px;
            height: 85px;
            background: #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: bold;
            color: #2f5d46;
            margin: 0 auto 10px auto;
        }

        .logo-text {
            font-weight: 600;
            font-size: 16px;
        }

        .sidebar a {
            text-decoration: none;
            color: #e4f5ec;
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 10px;
            display: block;
            transition: 0.3s;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
            color: white;
        }

        .content {
            flex: 1;
            padding: 30px;
        }

        hr {
            border-color: rgba(255,255,255,0.2);
        }
    </style>
</head>

<body>

<div class="wrapper">

    <div class="sidebar">

        <!-- LOGO -->
        <div class="logo">
            <div class="logo-circle">
                AP
            </div>
            <div class="logo-text">
                Admin Pengaduan
            </div>
        </div>

        <!-- MENU -->
        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <a href="{{ route('admin.pengaduan.index') }}"
           class="{{ request()->routeIs('admin.pengaduan.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text me-2"></i> Data Pengaduan
        </a>

        <a href="{{ route('admin.siswa.index') }}"
           class="{{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
            <i class="bi bi-mortarboard me-2"></i> Data Siswa
        </a>

        <hr class="my-4">

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-light w-100">
                Logout
            </button>
        </form>

    </div>

    <div class="content">
        @yield('content')
    </div>

</div>

</body>
</html>