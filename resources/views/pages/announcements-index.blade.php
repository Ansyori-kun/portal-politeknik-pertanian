@extends('layouts.app')

@section('title', 'Pengumuman Kampus — Politeknik Pertanian Nusantara')
@section('meta_description', 'Pengumuman resmi terbaru Politeknik Pertanian Nusantara seputar akademik, beasiswa, dan penelitian.')

@section('content')
    <x-page-header
        eyebrow="Informasi Resmi"
        title="Pengumuman Kampus"
        subtitle="Informasi resmi terbaru seputar akademik, beasiswa, penelitian, dan kegiatan di Politeknik Pertanian Nusantara."
    />

    <section class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop flex flex-col gap-gutter-lg">
            <p class="font-body text-body-md text-light-on-surface-variant">
                Menampilkan <span class="font-bold text-light-primary tabular-nums">{{ count($announcements) }}</span> pengumuman aktif kampus.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                @foreach ($announcements as $announcement)
                    <x-announcement-card :announcement="$announcement" variant="card" :show-excerpt="true" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
