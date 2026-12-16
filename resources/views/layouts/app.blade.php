<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Katalog Peralatan Kantor')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fb; }
        .navbar-brand { font-weight: 700; letter-spacing: .3px; }
        .card { border: 0; border-radius: 14px; box-shadow: 0 2px 14px rgba(30, 41, 90, .08); }
        .table thead th { font-size: .8rem; text-transform: uppercase; letter-spacing: .5px; color: #6b7280; }
    </style>
</head>
<body>
@auth
<nav class="navbar navbar-expand-sm navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('equipment.index') }}"><i class="bi bi-box-seam me-1"></i> Katalog Peralatan</a>
        <div class="ms-auto d-flex align-items-center gap-2 text-white">
            <span class="small text-end">{{ auth()->user()->name }}
                <span class="badge bg-light text-primary">{{ ucfirst(auth()->user()->role) }}</span></span>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-right"></i> Keluar</button>
            </form>
        </div>
    </div>
</nav>
@endauth
<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
