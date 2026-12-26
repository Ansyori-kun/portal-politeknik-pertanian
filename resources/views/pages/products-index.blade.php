@extends('layouts.app')

@section('title', 'Katalog Produk Pertanian — Politeknik Pertanian Nusantara')
@section('meta_description', 'Katalog produk unit usaha Politeknik Pertanian Nusantara: produk pertanian segar, hasil olahan, sarana tani, dan produk unggulan kampus lainnya.')

@section('content')
    {{-- Header & Filter --}}
    <section class="bg-light-primary text-light-on-primary py-section-sm">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-secondary-container uppercase">Unit Usaha Kampus</span>
                <h1 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-primary text-balance">Katalog Produk Pertanian</h1>
                <p class="font-body text-body-lg text-light-on-primary-container max-w-prose">
                    Hasil panen segar dan produk olahan berkualitas dari kebun percobaan serta unit inkubasi bisnis Politeknik Pertanian Nusantara.
                </p>
            </div>

            <div class="bg-light-primary-container/60 border border-light-secondary/30 rounded-md p-gutter-md flex flex-col lg:flex-row gap-gutter-md items-stretch lg:items-center justify-between">
                <form action="{{ route('products.index') }}" method="GET" role="search" class="flex flex-col sm:flex-row sm:items-center gap-gutter-sm flex-1 w-full lg:max-w-xl">
                    @if ($activeCategory !== 'Semua')
                        <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                    @endif
                    <div class="relative flex-1">
                        <label for="product-search" class="sr-only">Cari nama produk pertanian</label>
                        <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                        <input
                            id="product-search"
                            type="search"
                            name="q"
                            value="{{ $searchQuery }}"
                            placeholder="Cari nama produk, kategori, atau deskripsi..."
                            class="w-full pl-10 pr-4 py-gutter-sm rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-body text-body-md placeholder:text-light-on-surface-variant/70 focus:border-light-secondary focus:outline-none focus-visible:outline-2 focus-visible:outline-light-secondary"
                        >
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm rounded border border-light-secondary/40 bg-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-secondary hover:text-light-on-secondary transition-colors duration-150 whitespace-nowrap">
                        <span>Cari</span>
                    </button>
                </form>

                <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Filter kategori produk">
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('products.index', array_filter(['q' => $searchQuery, 'kategori' => $category !== 'Semua' ? $category : null])) }}"
                            @class([
                                'px-gutter-md py-gutter-xs rounded-full font-label text-label-md transition-colors duration-150',
                                'bg-light-secondary text-light-on-secondary' => $activeCategory === $category,
                                'bg-light-primary-container text-light-on-primary-container hover:bg-light-secondary hover:text-light-on-secondary' => $activeCategory !== $category,
                            ])
                            @if ($activeCategory === $category) aria-current="true" @endif
                        >{{ $category }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Katalog Produk --}}
    <section class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop flex flex-col gap-gutter-lg">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-md">
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Menampilkan <span class="font-bold text-light-primary tabular-nums">{{ $totalResults }}</span> produk unggulan unit usaha kampus
                    @if ($searchQuery !== '')
                        untuk pencarian &ldquo;{{ $searchQuery }}&rdquo;
                    @endif
                    @if ($activeCategory !== 'Semua')
                        pada kategori {{ $activeCategory }}
                    @endif
                </p>

                @if ($searchQuery !== '' || $activeCategory !== 'Semua')
                    <a
                        href="{{ route('products.index') }}"
                        class="inline-flex items-center gap-gutter-xs self-start sm:self-auto text-light-secondary hover:text-light-primary font-label text-label-md transition-colors duration-150"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">restart_alt</span>
                        <span>Reset Filter</span>
                    </a>
                @endif
            </div>

            @if ($products->isEmpty())
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-section-sm text-center flex flex-col items-center gap-gutter-md">
                    <div class="w-14 h-14 rounded-full bg-light-surface-container flex items-center justify-center text-light-on-surface-variant">
                        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">search_off</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs max-w-md">
                        <h2 class="font-title text-title-lg text-light-on-surface">{{ $totalProducts === 0 ? 'Belum ada produk' : 'Produk tidak ditemukan' }}</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            @if ($totalProducts === 0)
                                Unit Usaha Kampus belum menambahkan produk ke katalog. Silakan kembali lagi nanti.
                            @else
                                Maaf, belum ada produk yang sesuai dengan kata kunci atau kategori yang dipilih.
                            @endif
                        </p>
                    </div>
                    <a
                        href="{{ route('products.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">refresh</span>
                        <span>Tampilkan Semua Produk</span>
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                {{ $products->links('components.pagination') }}
            @endif
        </div>
    </section>
@endsection
