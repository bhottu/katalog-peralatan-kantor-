@extends('layouts.base')

@section('body')
@php
    $user = auth()->user();
    $isAdmin = $user->role === 'admin';
    $nav = [
        ['route' => 'dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard', 'match' => 'dashboard'],
        ['route' => 'equipment.index', 'icon' => 'package', 'label' => 'Daftar Peralatan', 'match' => 'equipment.*'],
    ];
    $nav[] = ['route' => 'categories.index', 'icon' => 'layers', 'label' => 'Kategori', 'match' => 'categories.*'];
    $nav[] = ['route' => 'settings.index', 'icon' => 'settings', 'label' => 'Pengaturan', 'match' => 'settings.*'];
    $roleLabel = $isAdmin ? 'Administrator' : 'Viewer';
@endphp

<!-- Topbar -->
<header class="bg-topbar border-b border-line h-12 px-3 sm:px-4 flex items-center justify-between sticky top-0 z-40 shrink-0">
    <div class="flex items-center gap-2 sm:gap-3 min-w-0">
        <button @click="sidebarOpen = !sidebarOpen" type="button" aria-label="Menu"
                class="lg:hidden inline-flex h-10 w-10 items-center justify-center text-t3 hover:text-t1 hover:bg-base rounded-[2px]">
            <x-ui.icon name="menu" class="w-4 h-4" />
        </button>
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 text-t1 hover:text-t1 shrink-0">
            <span class="w-7 h-7 bg-brand rounded-[2px] flex items-center justify-center"><x-ui.icon name="package" class="w-4 h-4 text-white" /></span>
            <span class="font-semibold tracking-tight text-[14px]">Katalog<span class="text-brand">Peralatan</span></span>
            <span class="hidden sm:inline text-[10px] font-medium uppercase tracking-wider px-1.5 py-0.5 bg-base border border-line2 text-brand rounded-[2px]">Kantor</span>
        </a>
    </div>

    <div class="flex items-center gap-3 sm:gap-4 text-xs">
        <a href="{{ route('api.equipment') }}" target="_blank" rel="noopener"
           class="hidden sm:inline-flex items-center gap-1.5 px-2 py-1 bg-side border border-line rounded-[2px] text-[11px] text-t3 hover:text-t1">
            <span class="w-1.5 h-1.5 rounded-full bg-ok"></span><span>API JSON</span>
        </a>

        <x-theme-toggle />

        <!-- Profile dropdown -->
        <div class="relative" @click.outside="profileOpen = false">
            <button @click="profileOpen = !profileOpen" type="button" :aria-expanded="profileOpen.toString()" aria-haspopup="menu"
                    class="flex items-center gap-2 px-1.5 py-1 rounded-[2px] text-t3 hover:text-t1 hover:bg-side transition cursor-pointer">
                <span class="w-6 h-6 rounded-full border border-t5 flex items-center justify-center text-[10px] font-medium text-t1 shrink-0">{{ strtoupper(mb_substr($user->name, 0, 2)) }}</span>
                <span class="hidden sm:inline text-[12px] text-t1 truncate max-w-[160px]">{{ $user->name }}</span>
                <span class="hidden md:inline px-1.5 py-0.5 bg-panel border border-line2 text-[10px] text-t3 rounded-[2px]">{{ $roleLabel }}</span>
                <x-ui.icon name="chevron-down" class="w-3.5 h-3.5 text-t4" />
            </button>
            <div x-show="profileOpen" x-cloak role="menu"
                 class="absolute right-0 mt-1.5 w-60 bg-pop border border-line2 rounded-[2px] shadow-xl z-50 py-1 text-[12.5px]">
                <div class="px-3.5 py-2 border-b border-line">
                    <div class="text-t1 font-medium truncate">{{ $user->name }}</div>
                    <div class="text-[11px] text-t4 truncate">{{ $user->email }}</div>
                </div>
                <a href="{{ route('profile.index') }}" role="menuitem" class="flex items-center gap-2.5 px-3.5 py-2 text-t2 hover:bg-hov hover:text-t1 transition">
                    <x-ui.icon name="user" class="w-3.5 h-3.5 text-t3" /><span>Profil Saya</span>
                </a>
                <a href="{{ route('settings.index') }}" role="menuitem" class="flex items-center gap-2.5 px-3.5 py-2 text-t2 hover:bg-hov hover:text-t1 transition">
                    <x-ui.icon name="settings" class="w-3.5 h-3.5 text-t3" /><span>Pengaturan</span>
                </a>
                <a href="{{ route('api.equipment') }}" target="_blank" role="menuitem" class="flex items-center gap-2.5 px-3.5 py-2 text-t2 hover:bg-hov hover:text-t1 transition">
                    <x-ui.icon name="file-code-2" class="w-3.5 h-3.5 text-t3" /><span>Endpoint API</span>
                </a>
                <a href="{{ route('dashboard') }}" role="menuitem" class="flex items-center gap-2.5 px-3.5 py-2 text-ok hover:bg-hov transition border-t border-line">
                    <x-ui.icon name="layout-dashboard" class="w-3.5 h-3.5" /><span>Dashboard</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="border-t border-line mt-1 pt-1">
                    @csrf
                    <button type="submit" role="menuitem" class="w-full flex items-center gap-2.5 px-3.5 py-2 text-danger hover:bg-hov transition cursor-pointer">
                        <x-ui.icon name="log-out" class="w-3.5 h-3.5" /><span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<div class="flex-1 flex min-h-0 relative">
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-x-0 bottom-0 top-12 z-30 bg-black/70 lg:hidden"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:sticky top-12 left-0 h-[calc(100dvh-3rem)] z-30 w-[232px] bg-side border-r border-line flex flex-col transition-transform duration-150 shrink-0">
        <div class="h-10 px-4 flex items-center justify-between border-b border-panel shrink-0">
            <div class="flex items-center gap-2 text-[12px] text-t3">
                <x-ui.icon name="menu" class="w-3.5 h-3.5 text-brand" /><span>Menu</span>
            </div>
            <button @click="sidebarOpen = false" type="button" aria-label="Tutup" class="lg:hidden text-t4 hover:text-t1">
                <x-ui.icon name="x" class="w-4 h-4" />
            </button>
        </div>

        <nav class="flex-1 min-h-0 overflow-y-auto py-1 text-[13px]" aria-label="Navigasi">
            @foreach ($nav as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-2.5 pl-4 pr-2 py-2.5 transition {{ $active ? 'bg-brand text-white font-medium' : 'text-t3 hover:bg-panel hover:text-t1' }}">
                    <x-ui.icon :name="$item['icon']" class="w-4 h-4 shrink-0 {{ $active ? 'text-white' : 'text-t4' }}" />
                    <span class="truncate">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="shrink-0 border-t border-line pt-2 pb-2 text-[12px] bg-side">
            <div class="px-4 pb-2 flex items-center gap-2 text-[11px] text-t4">
                <x-ui.icon name="shield-check" class="w-3.5 h-3.5" />
                <span>Peran: <span class="text-t3">{{ $roleLabel }}</span></span>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="px-4 pt-3 border-t border-panel">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2.5 px-3 py-2 text-[12.5px] font-medium text-danger bg-danger/15 border border-danger rounded-[2px] hover:bg-danger/30 focus:outline-none focus-visible:ring-2 focus-visible:ring-danger/60 focus-visible:ring-offset-2 focus-visible:ring-offset-side transition cursor-pointer">
                    <x-ui.icon name="log-out" class="w-4 h-4" /><span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <main class="flex-1 min-w-0 px-4 pt-4 pb-6 sm:px-6 sm:pt-5 overflow-x-hidden">
        <div class="max-w-[1480px] mx-auto">
            <div class="flex flex-wrap items-center justify-between gap-2.5 mb-4">
                <h1 class="text-[17px] sm:text-[18px] font-normal text-t1 tracking-tight leading-snug">@yield('page_title')</h1>
                <div class="flex flex-wrap items-center gap-2 shrink-0">@yield('page_actions')</div>
            </div>

            @if (session('success'))
                <div class="mb-4 px-4 py-3 bg-panel border border-line2 border-l-2 border-l-ok rounded-[2px] text-[13px] flex items-center justify-between gap-3">
                    <span>{{ session('success') }}</span>
                    <span class="text-[11px] font-medium text-ok uppercase tracking-wider shrink-0">OK</span>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 px-4 py-3 bg-panel border border-line2 border-l-2 border-l-danger rounded-[2px] text-[13px] flex items-center justify-between gap-3">
                    <span>{{ session('error') }}</span>
                    <span class="text-[11px] font-medium text-danger uppercase tracking-wider shrink-0">Error</span>
                </div>
            @endif
            @if ($errors->any() && ! $errors->hasAny(['code','name','category_id','is_active','current_password','password']))
                <div class="mb-4 px-4 py-3 bg-panel border border-line2 border-l-2 border-l-danger rounded-[2px] text-xs">
                    @foreach ($errors->all() as $err)<div>{{ $err }}</div>@endforeach
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
@endsection
