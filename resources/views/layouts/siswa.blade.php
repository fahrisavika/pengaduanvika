<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: #1e3a2f;
            position: fixed;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
        }

        .sidebar .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar .logo h5 {
            color: white;
            margin-top: 10px;
        }

        .sidebar a {
            text-decoration: none;
            color: #cbd5e1;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
            display: block;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }

        .sidebar hr {
            border-color: rgba(255,255,255,0.2);
        }

        /* CONTENT */
        .content {
            margin-left: 240px;
            padding: 30px;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        <div style="
            width:60px;
            height:60px;
            background:#fff;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            margin:auto;
            font-weight:bold;
            color:#1e3a2f;
        ">
            S
        </div>
        <h5>Siswa</h5>
    </div>

    <a href="{{ route('siswa.pengaduan.index') }}"
       class="{{ request()->routeIs('siswa.pengaduan.index') ? 'active' : '' }}">
        🏠 Dashboard
    </a>

    <a href="{{ route('siswa.pengaduan.create') }}"
       class="{{ request()->routeIs('siswa.pengaduan.create') ? 'active' : '' }}">
        ➕ Buat Pengaduan
    </a>

    <hr>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-light w-100">Logout</button>
    </form>

</div>

<!-- CONTENT -->
<div class="content">
    @yield('content')
</div>

</body>
</html>