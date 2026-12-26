@extends('layouts.app')

@section('title', 'Program Studi — Politeknik Pertanian Nusantara')
@section('meta_description', 'Daftar program studi Diploma III (D3) dan Sarjana Terapan (D4) Politeknik Pertanian Nusantara.')

@section('content')
    <x-page-header
        eyebrow="Pendidikan Vokasi"
        title="Daftar Program Studi"
        subtitle="Pilihan program Diploma III (D3) dan Sarjana Terapan (D4) dengan kurikulum praktik lapang dan kemitraan industri pertanian."
    />

    <section class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop flex flex-col gap-gutter-lg">
            <p class="font-body text-body-md text-light-on-surface-variant">
                Menampilkan <span class="font-bold text-light-primary tabular-nums">{{ count($programs) }}</span> program studi unggulan yang dirancang bersama mitra industri agribisnis.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($programs as $program)
                    <x-study-program-card :program="$program" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
