@php
    use App\Data\PortalData;

    $campus = PortalData::campus();
    $adminUrl = route('login');

    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
        ['label' => 'Program Studi', 'route' => 'study-programs', 'active' => request()->routeIs('study-programs')],
        ['label' => 'Fasilitas', 'route' => 'facilities', 'active' => request()->routeIs('facilities')],
        ['label' => 'Berita', 'route' => 'news.index', 'active' => request()->routeIs('news.*')],
        ['label' => 'Produk Kampus', 'route' => 'products.index', 'active' => request()->routeIs('products.*')],
    ];
@endphp

<header
    class="sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant"
    x-data="{ mobileOpen: false }"
    @keydown.escape.window="mobileOpen = false"
    @resize.window="if (window.innerWidth >= 1024) mobileOpen = false"
>
    <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop h-16 lg:h-20 flex items-center justify-between gap-gutter-sm lg:gap-gutter-lg">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm min-w-0" aria-label="{{ $campus['name'] }} — Beranda">
            <span class="w-9 h-9 lg:w-10 lg:h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">eco</span>
            </span>
            <span class="flex flex-col min-w-0 lg:hidden">
                <span class="font-headline text-title-md text-light-primary leading-tight truncate">Poltani Nusantara</span>
                <span class="font-label text-label-sm text-light-secondary">Portal Resmi</span>
            </span>
            <span class="hidden lg:flex flex-col min-w-0">
                <span class="font-headline text-title-md text-light-primary leading-tight">{{ $campus['brand_top'] }}</span>
                <span class="font-label text-label-sm text-light-secondary uppercase">{{ $campus['brand_bottom'] }}</span>
            </span>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'font-label text-label-lg transition-colors duration-150',
                        'text-light-primary border-b-2 border-light-primary py-gutter-xs' => $item['active'],
                        'text-light-on-surface-variant hover:text-light-primary' => ! $item['active'],
                    ])
                    @if ($item['active']) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-gutter-sm shrink-0">
            <a
                href="{{ $adminUrl }}"
                class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-light-surface-container-lowest text-light-primary border border-light-outline font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-150"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                <span>Login Admin</span>
            </a>

            <button
                type="button"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low transition-colors duration-150"
                @click="mobileOpen = ! mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                aria-controls="mobile-nav"
                aria-label="Buka menu navigasi"
            >
                <span class="material-symbols-outlined text-title-lg" x-show="! mobileOpen" aria-hidden="true">menu</span>
                <span class="material-symbols-outlined text-title-lg" x-show="mobileOpen" x-cloak aria-hidden="true">close</span>
            </button>
        </div>
    </div>

    <div
        id="mobile-nav"
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-page-margin-mobile py-gutter-md"
    >
        <nav aria-label="Navigasi Mobile" class="flex flex-col gap-gutter-xs">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @click="mobileOpen = false"
                    @class([
                        'py-gutter-sm font-label text-label-lg transition-colors',
                        'text-light-primary' => $item['active'],
                        'text-light-on-surface-variant hover:text-light-primary' => ! $item['active'],
                    ])
                    @if ($item['active']) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            @endforeach

            <a
                href="{{ route('announcements.index') }}"
                @click="mobileOpen = false"
                @class([
                    'py-gutter-sm font-label text-label-lg transition-colors',
                    'text-light-primary' => request()->routeIs('announcements.*'),
                    'text-light-on-surface-variant hover:text-light-primary' => ! request()->routeIs('announcements.*'),
                ])
            >Pengumuman</a>

            <a
                href="{{ $adminUrl }}"
                class="mt-gutter-xs py-gutter-sm px-gutter-md rounded bg-light-primary text-light-on-primary text-center font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150"
            >Login Admin</a>
        </nav>
    </div>
</header>
