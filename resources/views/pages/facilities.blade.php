@extends('layouts.app')

@section('title', 'Fasilitas Kampus — Politeknik Pertanian Nusantara')
@section('meta_description', 'Galeri fasilitas praktikum dan sarana belajar Politeknik Pertanian Nusantara.')

@section('content')
    <x-page-header
        eyebrow="Sarana & Prasarana"
        title="Galeri Fasilitas Kampus"
        subtitle="Lingkungan belajar praktik berstandar industri yang mendukung riset agronomi, bioteknologi, dan mekanisasi pertanian."
    />

    <section class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop flex flex-col gap-gutter-lg">
            <p class="font-body text-body-md text-light-on-surface-variant">
                Menampilkan <span class="font-bold text-light-primary tabular-nums">{{ count($facilities) }}</span> fasilitas unggulan kampus.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-xl items-stretch">
                @foreach ($facilities as $facility)
                    <x-facility-card :facility="$facility" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
