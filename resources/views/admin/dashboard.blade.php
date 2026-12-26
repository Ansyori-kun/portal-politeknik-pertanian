@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard')

@section('content')
    @php
        $cards = [
            ['key' => 'posts', 'label' => 'Berita', 'icon' => 'newspaper', 'route' => 'admin.posts.index'],
            ['key' => 'announcements', 'label' => 'Pengumuman', 'icon' => 'campaign', 'route' => 'admin.announcements.index'],
            ['key' => 'products', 'label' => 'Produk', 'icon' => 'inventory_2', 'route' => 'admin.products.index'],
            ['key' => 'users', 'label' => 'Pengguna', 'icon' => 'group', 'route' => 'admin.users.index'],
            ['key' => 'study_programs', 'label' => 'Program Studi', 'icon' => 'school', 'route' => null],
            ['key' => 'facilities', 'label' => 'Fasilitas', 'icon' => 'domain', 'route' => null],
            ['key' => 'hero_slides', 'label' => 'Hero Slide', 'icon' => 'view_carousel', 'route' => null],
            ['key' => 'testimonials', 'label' => 'Testimoni', 'icon' => 'format_quote', 'route' => null],
            ['key' => 'site_links', 'label' => 'Tautan Kampus', 'icon' => 'link', 'route' => null],
            ['key' => 'pages', 'label' => 'Halaman', 'icon' => 'article', 'route' => null],
        ];
    @endphp

    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Dashboard</span>
            <h1 class="font-headline text-headline-lg text-light-on-surface">Selamat datang, {{ $user->name }}</h1>
            @if ($user->isAdmin())
                <p class="font-body text-body-lg text-light-on-surface-variant">Anda masuk sebagai <strong class="font-label text-light-primary">Admin</strong>. Anda memiliki akses ke seluruh modul pengelolaan portal.</p>
            @else
                <p class="font-body text-body-lg text-light-on-surface-variant">Anda masuk sebagai <strong class="font-label text-light-primary">Editor</strong>. Anda dapat mengelola berita dan pengumuman.</p>
            @endif
        </div>

        <section aria-labelledby="stats-title" class="flex flex-col gap-gutter-md">
            <h2 id="stats-title" class="font-headline text-headline-sm text-light-on-surface">Ringkasan Data</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
                @foreach ($cards as $card)
                    @continue(! array_key_exists($card['key'], $stats))
                    @php
                        $value = $stats[$card['key']];
                        $linked = $card['route'] !== null && \Illuminate\Support\Facades\Route::has($card['route']);
                    @endphp
                    @if ($linked)
                        <a href="{{ route($card['route']) }}" class="group rounded-lg border border-light-outline-variant/70 bg-light-surface-container-lowest p-gutter-lg flex items-center justify-between gap-gutter-md hover:border-light-secondary hover:shadow-sm transition-all">
                    @else
                        <div class="rounded-lg border border-light-outline-variant/70 bg-light-surface-container-lowest p-gutter-lg flex items-center justify-between gap-gutter-md">
                    @endif
                            <div class="flex flex-col gap-gutter-xs min-w-0">
                                <span class="font-label text-label-md uppercase tracking-wider text-light-on-surface-variant">{{ $card['label'] }}</span>
                                <span class="font-mono text-headline-md text-light-primary tabular-nums">{{ $value }}</span>
                            </div>
                            <span @class([
                                'material-symbols-outlined text-[28px] shrink-0',
                                'text-light-secondary group-hover:text-light-primary transition-colors' => $linked,
                                'text-light-on-surface-variant/60' => ! $linked,
                            ]) aria-hidden="true">{{ $card['icon'] }}</span>
                    @if ($linked)
                        </a>
                    @else
                        </div>
                    @endif
                @endforeach
            </div>
        </section>

        @unless ($user->isAdmin())
            <div role="note" class="rounded-md border border-light-outline-variant/70 bg-light-surface-container-low p-gutter-md flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-[20px] text-light-secondary shrink-0" aria-hidden="true">info</span>
                <p class="font-body text-body-md text-light-on-surface-variant">Modul produk dan manajemen pengguna hanya dapat diakses oleh Admin.</p>
            </div>
        @endunless
    </div>
@endsection
