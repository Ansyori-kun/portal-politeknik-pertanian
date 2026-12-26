@extends('layouts.app')

@section('title', 'Berita & Kegiatan Kampus — Politeknik Pertanian Nusantara')
@section('meta_description', 'Berita terbaru seputar riset, kemitraan, prestasi, dan kegiatan kampus Politeknik Pertanian Nusantara.')

@section('content')
    <x-page-header
        eyebrow="Portal Informasi"
        title="Berita & Kegiatan Kampus"
        subtitle="Informasi terbaru seputar riset terapan, kemitraan industri, prestasi mahasiswa, dan kegiatan akademik di Politeknik Pertanian Nusantara."
    >
        <div class="flex flex-col lg:flex-row gap-gutter-md items-stretch lg:items-center justify-between pt-gutter-xs">
            <form action="{{ route('news.index') }}" method="GET" role="search" class="relative flex-1 lg:max-w-md">
                @if ($activeCategory !== 'Semua')
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                <label for="news-search" class="sr-only">Cari berita</label>
                <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                <input
                    id="news-search"
                    type="search"
                    name="q"
                    value="{{ $searchQuery }}"
                    placeholder="Cari berita, riset, atau prestasi..."
                    class="w-full pl-10 pr-20 py-gutter-sm rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-body text-body-md placeholder:text-light-on-surface-variant/70 focus:border-light-secondary focus:outline-none focus-visible:outline-2 focus-visible:outline-light-secondary"
                >
                <button
                    type="submit"
                    class="absolute right-1.5 top-1/2 -translate-y-1/2 px-gutter-md py-gutter-xs rounded bg-light-secondary text-light-on-secondary font-label text-label-md hover:bg-light-secondary-container hover:text-light-on-secondary-container transition-colors duration-150"
                >Cari</button>
            </form>

            <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Filter kategori berita">
                @foreach ($categories as $category)
                    <a
                        href="{{ route('news.index', array_filter(['q' => $searchQuery, 'kategori' => $category !== 'Semua' ? $category : null])) }}"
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
    </x-page-header>

    <section class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop">
            @if ($totalResults === 0)
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-section-sm text-center flex flex-col items-center gap-gutter-md">
                    <div class="w-14 h-14 rounded-full bg-light-surface-container flex items-center justify-center text-light-on-surface-variant">
                        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">search_off</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs max-w-md">
                        <h2 class="font-headline text-headline-md text-light-on-surface">Berita tidak ditemukan</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            Belum ada berita yang sesuai dengan kata kunci atau kategori yang dipilih. Coba gunakan kata kunci lain atau tampilkan semua berita.
                        </p>
                    </div>
                    <a
                        href="{{ route('news.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">refresh</span>
                        <span>Tampilkan Semua Berita</span>
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                    <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <h2 class="font-headline text-headline-md text-light-on-surface">Daftar Berita</h2>
                            <p class="font-body text-body-sm text-light-on-surface-variant">
                                Menampilkan <span class="font-bold text-light-primary tabular-nums">{{ $totalResults }}</span> berita
                                @if ($searchQuery !== '')
                                    untuk pencarian &ldquo;{{ $searchQuery }}&rdquo;
                                @endif
                                @if ($activeCategory !== 'Semua')
                                    pada kategori {{ $activeCategory }}
                                @endif
                            </p>
                        </div>

                        <div class="flex flex-col gap-gutter-md">
                            @forelse ($news as $item)
                                <x-news-card :news="$item" />
                            @empty
                                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg">
                                    <p class="font-body text-body-md text-light-on-surface-variant">Tidak ada berita pada halaman ini.</p>
                                </div>
                            @endforelse
                        </div>

                        {{ $news->links('components.pagination') }}
                    </div>

                    <div class="lg:col-span-7">
                        @if ($featuredNews)
                            <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
                                <img
                                    src="{{ asset($featuredNews['image']) }}"
                                    alt="{{ $featuredNews['image_alt'] ?? $featuredNews['title'] }}"
                                    class="w-full h-64 lg:h-80 object-cover"
                                >
                                <div class="p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                                    <div class="flex flex-wrap items-center gap-gutter-sm">
                                        <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">{{ $featuredNews['category'] }}</span>
                                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $featuredNews['date'] }} • Oleh {{ $featuredNews['author'] }}</span>
                                    </div>

                                    <h2 class="font-headline text-headline-lg text-light-on-surface text-balance">{{ $featuredNews['title'] }}</h2>

                                    <p class="font-body text-body-lg text-light-on-surface text-pretty">
                                        {{ $featuredNews['body'][0] }}
                                    </p>

                                    @foreach (array_slice($featuredNews['body'], 1, 1) as $paragraph)
                                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $paragraph }}</p>
                                    @endforeach

                                    <div class="pt-gutter-sm border-t border-light-outline-variant">
                                        <a
                                            href="{{ route('news.show', $featuredNews['slug']) }}"
                                            class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150"
                                        >
                                            <span>Baca Selengkapnya di Halaman Detail</span>
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
