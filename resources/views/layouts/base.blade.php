<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Katalog Peralatan Kantor')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|jetbrains-mono:400,500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: #1B1B1B; }
        .ops-panel { background-color: #242424; border: 1px solid #303030; border-radius: 2px; }
        .ops-panel-header { padding: .75rem 1rem; border-bottom: 1px solid #303030; display: flex; align-items: center; justify-content: space-between; gap: .75rem; }
        .ops-panel-title { font-size: .8125rem; font-weight: 600; color: #E8E8E8; letter-spacing: .01em; }
        .ops-kpi-value { font-size: 1.75rem; line-height: 1; font-weight: 700; letter-spacing: -.02em; font-variant-numeric: tabular-nums; color: #E8E8E8; }
        .ops-kpi-label { font-size: .6875rem; line-height: 1.25; color: #A3A3A3; }
        .ops-input, .ops-select { background-color: #1B1B1B; border: 1px solid #383838; border-radius: 2px; color: #E8E8E8; font-size: .8125rem; padding: .5rem .75rem; transition: border-color 120ms, background-color 120ms; }
        .ops-input::placeholder { color: #777; }
        .ops-input:focus, .ops-select:focus { outline: none; border-color: #0089E8; background-color: #171717; }
        .ops-input.is-invalid, .ops-select.is-invalid { border-color: #E85B64; }
        .ops-select option { background-color: #1B1B1B; color: #E8E8E8; }
        .ops-label { display: block; font-size: .75rem; font-weight: 500; color: #A3A3A3; margin-bottom: .35rem; }
        .ops-error { font-size: 11px; color: #E85B64; margin-top: .25rem; }
        .ops-btn { display: inline-flex; align-items: center; justify-content: center; gap: .4rem; border-radius: 2px; font-size: .8125rem; font-weight: 500; padding: .5rem .875rem; transition: background-color 120ms, border-color 120ms, color 120ms; cursor: pointer; }
        .ops-btn:disabled { opacity: .45; cursor: not-allowed; }
        .ops-btn-primary { background-color: #0089E8; color: #fff; border: 1px solid #0089E8; }
        .ops-btn-primary:hover:not(:disabled) { background-color: #159BFF; border-color: #159BFF; }
        .ops-btn-secondary { background-color: #292929; color: #E8E8E8; border: 1px solid #383838; }
        .ops-btn-secondary:hover:not(:disabled) { background-color: #333; border-color: #4A4A4A; }
        .ops-btn-danger { background-color: rgba(232,91,100,.14); color: #E85B64; border: 1px solid rgba(232,91,100,.4); }
        .ops-btn-danger:hover:not(:disabled) { background-color: #E85B64; color: #fff; }
        .ops-btn-sm { font-size: .75rem; padding: .35rem .65rem; }
        .ops-table { width: 100%; border-collapse: collapse; text-align: left; font-size: .8125rem; }
        .ops-table thead th { background-color: #171717; color: #A3A3A3; font-size: .6875rem; font-weight: 500; letter-spacing: .03em; padding: .625rem .875rem; border-bottom: 1px solid #383838; white-space: nowrap; }
        .ops-table tbody td { padding: .625rem .875rem; height: 44px; border-bottom: 1px solid #2F2F2F; color: #E8E8E8; vertical-align: middle; }
        .ops-table tbody tr:hover { background-color: #303030; }
        .ops-table tbody tr:last-child td { border-bottom: 0; }
    </style>
    @stack('head')
</head>
<body class="text-[#E8E8E8] antialiased min-h-screen flex flex-col" x-data="{ sidebarOpen: false, profileOpen: false }"
      @keydown.escape.window="profileOpen = false; sidebarOpen = false">
@yield('body')
@stack('scripts')
</body>
</html>
