<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TaskMate')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body { background: #f4f7fb; color: #1f2a37; }
        .sidebar { width: 270px; min-height: 100vh; background: #1d4ed8; color: #fff; }
        .sidebar a { color: rgba(255,255,255,.85); text-decoration: none; display: block; padding: .75rem 1rem; border-radius: .75rem; }
        .sidebar a.active, .sidebar a:hover { background: rgba(255,255,255,.16); color: #fff; }
        .content { min-width: 0; }
        .card { border: 0; box-shadow: 0 8px 24px rgba(29,78,216,.08); }
        .badge-blue { background: #dbeafe; color: #1d4ed8; }
        .badge-orange { background: #ffedd5; color: #c2410c; }
        .badge-red { background: #fee2e2; color: #b91c1c; }
        .badge-green { background: #dcfce7; color: #166534; }
        @media (max-width: 991.98px) { .sidebar { width: 100%; min-height: auto; } }
    </style>
</head>
<body>
<div class="d-flex flex-column flex-lg-row">
    <aside class="sidebar p-4">
        <h1 class="h4 fw-bold">TaskMate</h1>
        <p class="small text-white-50">Kelola Tugas, Atur Waktu, Raih Prestasi.</p>
        <nav class="mt-4 d-grid gap-2">
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a>
            <a class="{{ request()->routeIs('tasks.index') ? 'active' : '' }}" href="{{ route('tasks.index') }}"><i class="bi bi-list-task me-2"></i>Daftar tugas</a>
            <a class="{{ request()->routeIs('tasks.create') ? 'active' : '' }}" href="{{ route('tasks.create') }}"><i class="bi bi-plus-circle me-2"></i>Tambah tugas</a>
        </nav>
    </aside>
    <div class="content flex-grow-1">
        <nav class="navbar bg-white border-bottom px-4">
            <span class="navbar-text">Pengingat tugas mahasiswa</span>
        </nav>
        <main class="p-4">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
