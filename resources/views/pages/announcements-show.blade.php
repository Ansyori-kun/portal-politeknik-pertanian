@extends('layouts.app')

@section('title', $announcement['title'].' — Pengumuman Politeknik Pertanian Nusantara')
@section('meta_description', $announcement['excerpt'])

@section('content')
    <x-page-header :eyebrow="'Pengumuman • '.$announcement['category']" :title="$announcement['title']">
        <div class="flex flex-wrap items-center gap-gutter-sm">
            <span class="font-body text-body-md text-light-on-primary-container">{{ $announcement['date'] }}</span>
            @if ($announcement['is_new'])
                <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Pengumuman Terbaru</span>
            @endif
        </div>
    </x-page-header>

    <section class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop flex flex-col gap-gutter-lg">
            <div>
                <a
                    href="{{ route('announcements.index') }}"
                    class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-150"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Pengumuman</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <article class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container-high text-light-on-surface-variant font-label text-label-sm">{{ $announcement['category'] }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $announcement['date'] }}</span>
                    </div>

                    <h2 class="font-headline text-headline-lg text-light-on-surface text-balance">{{ $announcement['title'] }}</h2>

                    @foreach ($announcement['body'] as $index => $paragraph)
                        <p @class([
                            'font-body text-pretty',
                            'text-body-lg text-light-on-surface' => $index === 0,
                            'text-body-md text-light-on-surface-variant' => $index > 0,
                        ])>{{ $paragraph }}</p>
                    @endforeach

                    <div class="pt-gutter-md border-t border-light-outline-variant">
                        <a
                            href="{{ route('announcements.index') }}"
                            class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-150"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke Daftar Pengumuman</span>
                        </a>
                    </div>
                </article>

                <aside class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
                        <span class="material-symbols-outlined text-headline-md text-light-primary" aria-hidden="true">campaign</span>
                        <h2 class="font-headline text-headline-md text-light-on-surface">Pengumuman Lainnya</h2>
                    </div>

                    <div class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach ($relatedAnnouncements as $item)
                            <x-announcement-card :announcement="$item" />
                        @endforeach
                    </div>

                    <a
                        href="{{ route('announcements.index') }}"
                        class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-150 pt-gutter-sm border-t border-light-outline-variant"
                    >
                        <span>Lihat Semua Pengumuman</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </aside>
            </div>
        </div>
    </section>
@endsection
