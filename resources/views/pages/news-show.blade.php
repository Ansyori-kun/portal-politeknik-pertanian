@extends('layouts.app')

@section('title', $news['title'].' — Berita Politeknik Pertanian Nusantara')
@section('meta_description', $news['excerpt'])

@section('content')
    <x-page-header :eyebrow="$news['category'].' • Berita Kampus'" :title="$news['title']">
        <p class="font-body text-body-md text-light-on-primary-container">
            {{ $news['date'] }} • Oleh {{ $news['author'] }}
        </p>
    </x-page-header>

    <section class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop flex flex-col gap-gutter-lg">
            <div>
                <a
                    href="{{ route('news.index') }}"
                    class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-150"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Berita</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <article class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
                    <img
                        src="{{ asset($news['image']) }}"
                        alt="{{ $news['image_alt'] ?? $news['title'] }}"
                        class="w-full h-64 md:h-96 object-cover"
                    >
                    <div class="p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">{{ $news['category'] }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $news['date'] }} • Oleh {{ $news['author'] }}</span>
                        </div>

                        <h2 class="font-headline text-headline-lg text-light-on-surface text-balance">{{ $news['title'] }}</h2>

                        @foreach ($news['body'] as $index => $paragraph)
                            <p @class([
                                'font-body text-pretty',
                                'text-body-lg text-light-on-surface' => $index === 0,
                                'text-body-md text-light-on-surface-variant' => $index > 0,
                            ])>{{ $paragraph }}</p>
                        @endforeach

                        <div class="pt-gutter-md border-t border-light-outline-variant">
                            <a
                                href="{{ route('news.index') }}"
                                class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-150"
                            >
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                                <span>Kembali ke Daftar Berita</span>
                            </a>
                        </div>
                    </div>
                </article>

                <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                        <div class="flex items-center gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
                            <span class="material-symbols-outlined text-headline-md text-light-primary" aria-hidden="true">newspaper</span>
                            <h2 class="font-headline text-headline-md text-light-on-surface">Berita Lainnya</h2>
                        </div>

                        <div class="flex flex-col divide-y divide-light-outline-variant">
                            @foreach ($relatedNews as $item)
                                <a href="{{ route('news.show', $item['slug']) }}" class="group py-gutter-md first:pt-0 last:pb-0 flex gap-gutter-sm">
                                    <img
                                        src="{{ asset($item['image']) }}"
                                        alt=""
                                        class="w-20 h-16 rounded object-cover shrink-0 border border-light-outline-variant"
                                        loading="lazy"
                                    >
                                    <span class="flex flex-col gap-gutter-xs">
                                        <span class="font-label text-label-sm text-light-secondary">{{ $item['category'] }} • {{ $item['date_short'] }}</span>
                                        <span class="font-title text-title-md text-light-on-surface group-hover:text-light-primary transition-colors">{{ $item['title'] }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>

                        <a
                            href="{{ route('news.index') }}"
                            class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-150 pt-gutter-sm border-t border-light-outline-variant"
                        >
                            <span>Lihat Semua Berita</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>

                    <div class="bg-light-primary text-light-on-primary rounded-lg p-gutter-lg flex flex-col gap-gutter-sm">
                        <span class="font-label text-label-md text-light-secondary-container uppercase">Unit Usaha Kampus</span>
                        <h2 class="font-headline text-headline-md text-light-on-primary">Produk Unggulan Kampus</h2>
                        <p class="font-body text-body-md text-light-on-primary-container">
                            Nikmati hasil panen segar dan produk olahan berkualitas langsung dari kebun dan unit usaha Politeknik Pertanian Nusantara.
                        </p>
                        <a
                            href="{{ route('products.index') }}"
                            class="self-start inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-light-secondary-container text-light-on-secondary-container font-label text-label-lg hover:bg-light-secondary hover:text-light-on-secondary transition-colors duration-150 mt-gutter-xs"
                        >
                            <span>Lihat Katalog Produk</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
