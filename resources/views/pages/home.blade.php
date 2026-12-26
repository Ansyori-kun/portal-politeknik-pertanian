@extends('layouts.app')

@section('title', 'Beranda — Politeknik Pertanian Nusantara')
@section('meta_description', 'Portal resmi Politeknik Pertanian Nusantara: pendidikan vokasi pertanian, program studi, fasilitas praktikum, berita, pengumuman, dan produk unit usaha kampus.')

@section('content')
    {{-- Hero Slider --}}
    <section
        class="relative bg-light-primary-container overflow-hidden"
        aria-roledescription="carousel"
        aria-label="Sorotan utama Politeknik Pertanian Nusantara"
        x-data="heroSlider({{ count($heroSlides) }}, 7000)"
        @mouseenter="pause()"
        @mouseleave="resume()"
        @focusin="pause()"
        @focusout="resume()"
    >
        <div class="relative min-h-[540px] flex items-end lg:items-center">
            @foreach ($heroSlides as $index => $slide)
                <div
                    class="absolute inset-0"
                    x-show="current === {{ $index }}"
                    @if ($index > 0) x-cloak @endif
                    :aria-hidden="current !== {{ $index }}"
                >
                    <img
                        src="{{ asset($slide['image']) }}"
                        alt="{{ $slide['image_alt'] }}"
                        class="absolute inset-0 w-full h-full object-cover"
                        @if ($index > 0) loading="lazy" @endif
                    >
                    <div class="absolute inset-0 bg-linear-to-t from-light-primary via-light-primary/80 to-light-primary/30 lg:bg-linear-to-r lg:from-light-primary/95 lg:via-light-primary/80 lg:to-light-primary/35"></div>

                    <div class="relative z-10 h-full max-w-7xl mx-auto w-full px-page-margin-mobile lg:px-page-margin-desktop pt-gutter-xl pb-20 lg:py-section-lg flex items-end lg:items-center">
                        <div class="max-w-2xl flex flex-col gap-gutter-md lg:gap-gutter-lg">
                            <span class="self-start inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md">
                                {{ $slide['badge'] }}
                            </span>

                            <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">
                                {{ $slide['title'] }}
                            </h1>

                            <p class="font-body text-body-md lg:text-body-lg text-light-on-primary-container text-pretty max-w-prose">
                                {{ $slide['description'] }}
                            </p>

                            <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-gutter-sm sm:gap-gutter-md pt-gutter-xs">
                                <a
                                    href="{{ route($slide['primary_route']) }}"
                                    class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm lg:py-gutter-md rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-secondary-container hover:text-light-on-secondary-container transition-colors duration-150"
                                >
                                    <span>{{ $slide['primary_label'] }}</span>
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                </a>

                                <a
                                    href="{{ route($slide['secondary_route']) }}"
                                    class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm lg:py-gutter-md rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-150"
                                >
                                    <span>{{ $slide['secondary_label'] }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Kontrol Slider --}}
            <div class="absolute z-20 bottom-gutter-md right-page-margin-mobile lg:bottom-gutter-lg lg:right-page-margin-desktop flex items-center gap-gutter-sm">
                <button
                    type="button"
                    class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-light-on-primary/30 bg-light-primary/50 text-light-on-primary hover:bg-light-secondary transition-colors duration-150"
                    @click="prev()"
                    aria-label="Slide sebelumnya"
                >
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
                </button>

                <div class="flex items-center gap-gutter-xs" role="tablist" aria-label="Pilih slide">
                    @foreach ($heroSlides as $index => $slide)
                        <button
                            type="button"
                            role="tab"
                            class="h-2.5 rounded-full transition-all duration-200"
                            :class="current === {{ $index }} ? 'w-6 bg-light-secondary-container' : 'w-2.5 bg-light-on-primary/40 hover:bg-light-on-primary/70'"
                            :aria-selected="(current === {{ $index }}).toString()"
                            @click="goTo({{ $index }})"
                            aria-label="Tampilkan slide {{ $index + 1 }}"
                        ></button>
                    @endforeach
                </div>

                <button
                    type="button"
                    class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-light-on-primary/30 bg-light-primary/50 text-light-on-primary hover:bg-light-secondary transition-colors duration-150"
                    @click="next()"
                    aria-label="Slide berikutnya"
                >
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
                </button>
            </div>
        </div>
    </section>

    {{-- Sambutan Direktur & Profil Singkat --}}
    <section id="profil" class="py-section-lg bg-light-surface scroll-mt-20">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col sm:flex-row gap-gutter-lg items-start">
                <img
                    src="{{ asset($campus['director_image']) }}"
                    alt="Potret {{ $campus['director_name'] }}, Direktur Politeknik Pertanian Nusantara"
                    class="w-24 h-24 sm:w-44 sm:h-44 rounded-md object-cover shrink-0 border border-light-outline-variant"
                >
                <div class="flex flex-col gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-secondary uppercase">Sambutan Direktur</span>
                        <h2 class="font-headline text-headline-md text-light-on-surface">Membangun Kemandirian Pangan dari Kampus Vokasi</h2>
                    </div>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        &ldquo;{{ $campus['director_quote'] }}&rdquo;
                    </p>
                    <div class="pt-gutter-sm border-t border-light-outline-variant">
                        <p class="font-title text-title-md text-light-on-surface">{{ $campus['director_name'] }}</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $campus['director_title'] }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 bg-light-surface-container-low border border-light-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary uppercase">Profil Singkat Kampus</span>
                    <h2 class="font-headline text-headline-md text-light-on-surface">{{ $profile['short_title'] }}</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        {{ $profile['short_text'] }}
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-gutter-sm sm:gap-gutter-md pt-gutter-sm border-t border-light-outline-variant">
                    @foreach ($profile['stats'] as $stat)
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-headline text-headline-md text-light-primary tabular-nums">{{ $stat['value'] }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                <a
                    href="{{ route('profile') }}"
                    class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-150"
                >
                    <span>Pelajari Sejarah &amp; Profil Lengkap</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Visi dan Misi --}}
    <section class="py-section-sm lg:py-section-lg bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-stretch">
            <div class="lg:col-span-5 bg-light-primary text-light-on-primary rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-md text-light-secondary-container uppercase">{{ $profile['vision_label'] }}</span>
                    <h2 class="font-headline text-headline-lg text-light-on-primary text-balance">
                        {{ $profile['vision_title'] }}
                    </h2>
                </div>
                <p class="font-body text-body-md text-light-on-primary-container">
                    {{ $profile['vision_description'] }}
                </p>
            </div>

            <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-light-secondary uppercase">Misi Utama</span>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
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

    {{-- Berita Terbaru & Pengumuman --}}
    <section id="berita" class="py-section-lg bg-light-surface scroll-mt-20">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <div class="flex items-end justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-secondary uppercase">Kabar Kampus</span>
                        <h2 class="font-headline text-headline-lg text-light-on-surface">Berita Terbaru</h2>
                    </div>
                    <a
                        href="{{ route('news.index') }}"
                        class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-150 whitespace-nowrap"
                    >
                        <span>Semua Berita</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    <x-news-card :news="$latestNews[0]" variant="featured" class="md:col-span-2" />
                    @foreach (array_slice($latestNews, 1) as $news)
                        <x-news-card :news="$news" />
                    @endforeach
                </div>
            </div>

            <aside class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-headline-md text-light-primary" aria-hidden="true">campaign</span>
                        <h2 class="font-headline text-headline-md text-light-on-surface">Pengumuman</h2>
                    </div>
                    <span class="inline-flex items-center justify-center min-w-[24px] h-6 px-gutter-sm rounded-full bg-light-primary/10 text-light-primary font-label text-label-sm tabular-nums">{{ count($latestAnnouncements) }}</span>
                </div>

                <div class="flex flex-col divide-y divide-light-outline-variant">
                    @foreach ($latestAnnouncements as $announcement)
                        <x-announcement-card :announcement="$announcement" />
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
    </section>

    {{-- Program Studi Unggulan --}}
    <section id="program-studi" class="py-section-lg bg-light-surface-container-low border-y border-light-outline-variant scroll-mt-20">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop flex flex-col gap-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <span class="font-label text-label-md text-light-secondary uppercase">Pendidikan Vokasi</span>
                    <h2 class="font-headline text-headline-lg text-light-on-surface">Program Studi Unggulan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Kurikulum dirancang bersama mitra industri untuk menguasai budidaya, teknologi pangan, dan manajemen agribisnis modern.
                    </p>
                </div>
                <a
                    href="{{ route('study-programs') }}"
                    class="self-start md:self-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-light-surface-container-lowest text-light-primary border border-light-outline font-label text-label-lg hover:bg-light-surface-container transition-colors duration-150"
                >
                    <span>Lihat Semua Program Studi</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                @foreach ($featuredPrograms as $program)
                    <x-study-program-card :program="$program" variant="icon" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas Kampus --}}
    <section id="fasilitas" class="py-section-lg bg-light-surface scroll-mt-20">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-6">
                <img
                    src="{{ asset($featuredFacility['image']) }}"
                    alt="{{ $featuredFacility['image_alt'] }}"
                    class="w-full h-72 lg:h-96 object-cover rounded-lg border border-light-outline-variant"
                    loading="lazy"
                >
            </div>

            <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary uppercase">Sarana &amp; Prasarana</span>
                    <h2 class="font-headline text-headline-lg text-light-on-surface">Fasilitas Praktikum Berstandar Industri</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        Setiap mahasiswa belajar langsung menggunakan fasilitas modern yang terintegrasi dengan kebun percobaan dan laboratorium pengujian mutu.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($facilities as $facility)
                        <div class="p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-headline-md text-light-primary shrink-0" aria-hidden="true">{{ $facility['icon'] }}</span>
                            <div>
                                <h3 class="font-title text-title-md text-light-on-surface">{{ $facility['name'] }}</h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $facility['short_description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    <a
                        href="{{ route('facilities') }}"
                        class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-150"
                    >
                        <span>Jelajahi Galeri Fasilitas Kampus</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Produk Unggulan Unit Usaha Kampus --}}
    <section id="produk" class="py-section-lg bg-light-surface-container-low border-y border-light-outline-variant scroll-mt-20">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop flex flex-col gap-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <span class="font-label text-label-md text-light-secondary uppercase">Unit Usaha Kampus</span>
                    <h2 class="font-headline text-headline-lg text-light-on-surface">Produk Unggulan Hasil Panen</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Produk pertanian segar dan olahan bermutu tinggi yang dibudidayakan serta diproses langsung oleh mahasiswa dan unit bisnis kampus.
                    </p>
                </div>
                <a
                    href="{{ route('products.index') }}"
                    class="self-start md:self-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150"
                >
                    <span>Lihat Semua Produk</span>
                </a>
            </div>

            @if ($featuredProducts->isEmpty())
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-section-sm text-center flex flex-col items-center gap-gutter-md">
                    <span class="material-symbols-outlined text-headline-lg text-light-on-surface-variant" aria-hidden="true">inventory_2</span>
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada produk unggulan yang ditampilkan. Kunjungi katalog produk untuk informasi terbaru.</p>
                    <a
                        href="{{ route('products.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150"
                    >
                        <span>Buka Katalog Produk</span>
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($featuredProducts as $product)
                        <x-product-card :product="$product" variant="home" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Testimoni Lulusan & Industri --}}
    <section class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop flex flex-col gap-gutter-xl">
            <div class="flex flex-col gap-gutter-xs max-w-2xl">
                <span class="font-label text-label-md text-light-secondary uppercase">Kata Alumni &amp; Mitra</span>
                <h2 class="font-headline text-headline-lg text-light-on-surface">Testimoni Lulusan &amp; Industri</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                @foreach ($testimonials as $testimonial)
                    <blockquote class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col justify-between gap-gutter-lg h-full">
                        <p class="font-body text-body-lg text-light-on-surface text-pretty">
                            &ldquo;{{ $testimonial['quote'] }}&rdquo;
                        </p>
                        <footer class="flex items-center gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
                            <div @class([
                                'w-11 h-11 rounded-full flex items-center justify-center font-label text-label-lg shrink-0',
                                'bg-light-primary text-light-on-primary' => $testimonial['avatar'] === 'primary',
                                'bg-light-secondary text-light-on-secondary' => $testimonial['avatar'] !== 'primary',
                            ]) aria-hidden="true">{{ $testimonial['initials'] }}</div>
                            <div>
                                <p class="font-title text-title-md text-light-on-surface">{{ $testimonial['name'] }}</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $testimonial['role'] }}</p>
                            </div>
                        </footer>
                    </blockquote>
                @endforeach
            </div>
        </div>
    </section>
@endsection
