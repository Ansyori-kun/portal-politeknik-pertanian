<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard Admin') — Portal Politeknik Pertanian Nusantara</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $authUser = auth()->user();
    $adminNav = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['route' => 'admin.posts.index', 'label' => 'Berita', 'icon' => 'newspaper', 'active' => request()->routeIs('admin.posts.*')],
        ['route' => 'admin.announcements.index', 'label' => 'Pengumuman', 'icon' => 'campaign', 'active' => request()->routeIs('admin.announcements.*')],
    ];
@endphp
<body class="bg-light-surface font-body text-light-on-surface antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
        {{-- Backdrop menu mobile --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/45 lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Sidebar Admin (desain Stitch) --}}
        <aside
            id="admin-sidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-light-primary text-light-on-primary flex flex-col justify-between shrink-0 overflow-y-auto transition-transform duration-200 lg:static lg:z-auto lg:translate-x-0 lg:min-h-screen"
            x-cloak
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            aria-label="Menu Admin"
        >
            <div class="flex flex-col">
                <div class="px-gutter-lg py-gutter-lg border-b border-light-primary-container flex items-center justify-between gap-gutter-sm">
                    <div class="flex items-center gap-gutter-sm min-w-0">
                        <div class="w-9 h-9 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">eco</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-headline text-title-md text-light-on-primary leading-tight truncate">Admin Poltani</span>
                            <span class="font-label text-label-sm text-light-on-primary-container">Portal Manajemen</span>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded border border-light-primary-container text-light-on-primary shrink-0"
                        aria-label="Tutup menu admin"
                        @click="sidebarOpen = false"
                    >
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
                    </button>
                </div>

                <nav aria-label="Navigasi admin" class="flex flex-col p-gutter-md gap-gutter-xs">
                    @foreach ($adminNav as $item)
                        <a href="{{ route($item['route']) }}"
                           @if ($item['active']) aria-current="page" @endif
                           @class([
                               'flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded font-label text-label-lg transition-colors duration-150',
                               'bg-light-secondary text-light-on-secondary' => $item['active'],
                               'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' => ! $item['active'],
                           ])>
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach

                    @can('viewAny', App\Models\Product::class)
                        <a href="{{ route('admin.products.index') }}"
                           @if (request()->routeIs('admin.products.*')) aria-current="page" @endif
                           @class([
                               'flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded font-label text-label-lg transition-colors duration-150',
                               'bg-light-secondary text-light-on-secondary' => request()->routeIs('admin.products.*'),
                               'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' => ! request()->routeIs('admin.products.*'),
                           ])>
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">inventory_2</span>
                            <span>Produk</span>
                        </a>
                    @endcan

                    @can('viewAny', App\Models\User::class)
                        <a href="{{ route('admin.users.index') }}"
                           @if (request()->routeIs('admin.users.*')) aria-current="page" @endif
                           @class([
                               'flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded font-label text-label-lg transition-colors duration-150',
                               'bg-light-secondary text-light-on-secondary' => request()->routeIs('admin.users.*'),
                               'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' => ! request()->routeIs('admin.users.*'),
                           ])>
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">group</span>
                            <span>Pengguna</span>
                        </a>
                    @endcan
                </nav>
            </div>

            <div class="p-gutter-md border-t border-light-primary-container flex flex-col gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm px-gutter-md min-w-0">
                    <span class="w-9 h-9 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center font-label text-label-lg shrink-0" aria-hidden="true">
                        {{ strtoupper(mb_substr($authUser->name, 0, 1)) }}
                    </span>
                    <div class="flex flex-col min-w-0">
                        <span class="font-label text-label-lg text-light-on-primary truncate">{{ $authUser->name }}</span>
                        <span class="font-body text-body-sm text-light-on-primary-container truncate">{{ $authUser->email }}</span>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-gutter-sm px-gutter-md">
                    <span @class([
                        'inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-sm uppercase tracking-wide',
                        'bg-light-secondary-container text-light-on-secondary-container' => $authUser->isAdmin(),
                        'bg-light-surface-container-highest text-light-on-surface' => ! $authUser->isAdmin(),
                    ])>{{ $authUser->isAdmin() ? 'Admin' : 'Editor' }}</span>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-light-on-primary-container hover:text-light-on-primary transition-colors">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                        <span>Portal Publik</span>
                    </a>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary font-label text-label-lg transition-colors">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">logout</span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Konten utama --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-light-surface-container-lowest border-b border-light-outline-variant px-page-margin-mobile lg:px-page-margin-desktop h-16 flex items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm min-w-0">
                    <button
                        type="button"
                        class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded border border-light-outline-variant text-light-on-surface shrink-0"
                        aria-label="Buka menu admin"
                        aria-controls="admin-sidebar"
                        :aria-expanded="sidebarOpen.toString()"
                        @click="sidebarOpen = true"
                    >
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                    </button>
                    <h1 class="font-headline text-title-lg text-light-on-surface truncate">@yield('header_title', 'Dashboard Admin')</h1>
                </div>

                <div class="flex items-center gap-gutter-sm shrink-0">
                    @yield('header_actions')
                </div>
            </header>

            <main class="flex-1 p-page-margin-mobile lg:p-page-margin-desktop flex flex-col gap-gutter-lg">
                @if (session('status'))
                    <div role="status" class="rounded-md border border-light-secondary/30 bg-light-secondary-container text-light-on-secondary-container px-gutter-md py-gutter-sm font-body text-body-md flex items-start gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">check_circle</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
