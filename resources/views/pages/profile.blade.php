@extends('layouts.app')

@section('title', 'Profil Institusi — Politeknik Pertanian Nusantara')
@section('meta_description', 'Sejarah, visi, misi, dan informasi kelembagaan Politeknik Pertanian Nusantara.')

@section('content')
    <x-page-header
        eyebrow="Tentang Institusi"
        title="Profil Politeknik Pertanian Nusantara"
        subtitle="Mengenal perjalanan sejarah, landasan visi dan misi, serta identitas kelembagaan sejak tahun 1987."
    />

    {{-- Sejarah Institusi --}}
    <section class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary uppercase">Sejarah Singkat</span>
                    <h2 class="font-headline text-headline-lg text-light-on-surface">Dari Akademi Perkebunan Menjadi Politeknik Vokasi Unggul</h2>
                </div>

                <div class="flex flex-col gap-gutter-md">
                    @foreach ($profile['history'] as $index => $paragraph)
                        <p @class([
                            'font-body text-light-on-surface-variant text-pretty',
                            'text-body-lg' => $index === 0,
                            'text-body-md' => $index > 0,
                        ])>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md pt-gutter-sm">
                    @foreach ($profile['timeline'] as $item)
                        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                            <span class="font-mono text-mono-md text-light-secondary tabular-nums">{{ $item['year'] }}</span>
                            <h3 class="font-title text-title-md text-light-on-surface">{{ $item['title'] }}</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $item['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <aside class="lg:col-span-5 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
                <img
                    src="{{ asset($profile['profile_image']) }}"
                    alt="Kawasan Kampus Politeknik Pertanian Nusantara"
                    class="w-full h-48 object-cover rounded-md border border-light-outline-variant"
                    loading="lazy"
                >
                <div class="flex flex-col gap-gutter-sm">
                    <h2 class="font-headline text-headline-md text-light-on-surface">Informasi Institusi</h2>
                    <dl class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach ($profile['info'] as $row)
                            <div class="py-gutter-sm flex justify-between gap-gutter-md">
                                <dt class="font-body text-body-md text-light-on-surface-variant">{{ $row['label'] }}</dt>
                                <dd @class([
                                    'font-title text-title-md text-right',
                                    'text-light-secondary' => ! empty($row['highlight']),
                                    'text-light-on-surface' => empty($row['highlight']),
                                ])>{{ $row['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </aside>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="py-section-lg bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-5 bg-light-primary text-light-on-primary rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col justify-between gap-gutter-lg">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-md text-light-secondary-container uppercase">Visi 2035</span>
                    <h2 class="font-headline text-headline-lg text-light-on-primary text-balance">
                        {{ $profile['vision_title'] }}
                    </h2>
                </div>
                <p class="font-body text-body-md text-light-on-primary-container">
                    {{ $profile['vision_long_description'] }}
                </p>
            </div>

            <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary uppercase">Arah Strategis</span>
                    <h2 class="font-headline text-headline-md text-light-on-surface">Misi &amp; Tujuan Strategis</h2>
                </div>
                <ul class="flex flex-col gap-gutter-md">
                    @foreach ($profile['missions'] as $mission)
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-title-lg text-light-secondary shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-md text-light-on-surface">{{ $mission }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
@endsection
