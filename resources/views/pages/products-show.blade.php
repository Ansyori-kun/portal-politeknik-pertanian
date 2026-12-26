@extends('layouts.app')

@section('title', $product->name.' — Produk Unit Usaha Politeknik Pertanian Nusantara')
@section('meta_description', \Illuminate\Support\Str::limit($product->description, 155))

@php
    $available = $product->status === \App\Models\Product::STATUS_AVAILABLE;
    $price = 'Rp '.number_format((float) $product->price, 0, ',', '.');
    $contactSubject = rawurlencode(($available ? 'Pemesanan ' : 'Tanya Ketersediaan ').$product->name);
    $paragraphs = preg_split('/\R+/', trim($product->description), -1, PREG_SPLIT_NO_EMPTY) ?: [];
@endphp

@section('content')
    <div class="py-section-sm lg:py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop flex flex-col gap-gutter-xl">
            {{-- Back Link --}}
            <div>
                <a
                    href="{{ route('products.index') }}"
                    class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-150"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Katalog Produk</span>
                </a>
            </div>

            {{-- Detail Produk Card --}}
            <article class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md lg:p-gutter-xl">
                {{-- Foto Produk Berukuran Besar --}}
                <div class="lg:col-span-6">
                    @if ($product->image_url)
                        <img
                            src="{{ $product->image_url }}"
                            alt="{{ $product->name }}"
                            class="w-full h-80 lg:h-[460px] object-cover rounded-md border border-light-outline-variant"
                        >
                    @else
                        <div class="w-full h-80 lg:h-[460px] rounded-md border border-light-outline-variant bg-light-surface-container flex flex-col items-center justify-center gap-gutter-sm text-light-on-surface-variant" role="img" aria-label="Belum ada gambar untuk {{ $product->name }}">
                            <span class="material-symbols-outlined text-display-md" aria-hidden="true">image</span>
                            <span class="font-body text-body-md">Belum ada foto produk</span>
                        </div>
                    @endif
                </div>

                {{-- Informasi Produk --}}
                <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-sm">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container-high text-light-on-surface-variant font-label text-label-sm">{{ $product->category }}</span>
                            <x-status-badge :status="$product->status" />
                        </div>

                        <h1 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
                            {{ $product->name }}
                        </h1>

                        <p class="font-mono text-headline-lg text-light-primary tabular-nums">
                            {{ $price }}<span class="font-body text-body-md text-light-on-surface-variant"> / {{ $product->unit }}</span>
                        </p>
                    </div>

                    {{-- Stok & Satuan Produk --}}
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md p-gutter-md rounded-md bg-light-surface-container-low border border-light-outline-variant">
                        <div class="flex flex-col gap-gutter-xs">
                            <dt class="font-label text-label-sm text-light-on-surface-variant uppercase">Satuan Produk</dt>
                            <dd class="font-title text-title-md text-light-on-surface">{{ $product->unit }}</dd>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <dt class="font-label text-label-sm text-light-on-surface-variant uppercase">{{ $available ? 'Stok Tersedia' : 'Status Stok' }}</dt>
                            <dd @class([
                                'font-mono text-title-md tabular-nums',
                                'text-light-secondary' => $available && $product->stock > 0,
                                'text-light-error' => ! $available || $product->stock === 0,
                            ])>
                                @if ($available)
                                    {{ $product->stock }} unit
                                @else
                                    Stok habis ({{ $product->stock }} unit)
                                @endif
                            </dd>
                        </div>
                    </dl>

                    {{-- Deskripsi Produk --}}
                    <div class="flex flex-col gap-gutter-sm">
                        <h2 class="font-title text-title-lg text-light-on-surface">Deskripsi Produk</h2>
                        @foreach ($paragraphs as $paragraph)
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm border-t border-light-outline-variant">
                        @if ($available)
                            <a
                                href="mailto:{{ $campus['unit_email'] }}?subject={{ $contactSubject }}"
                                class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150"
                            >
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">storefront</span>
                                <span>Hubungi Unit Usaha Kampus</span>
                            </a>
                            @if ($product->stock === 0)
                                <p class="font-body text-body-sm text-light-on-surface-variant">
                                    Stok saat ini kosong. Hubungi unit usaha untuk informasi ketersediaan berikutnya.
                                </p>
                            @endif
                        @else
                            <a
                                href="mailto:{{ $campus['unit_email'] }}?subject={{ $contactSubject }}"
                                class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-light-surface-container-lowest text-light-primary border border-light-outline font-label text-label-lg hover:bg-light-surface-container transition-colors duration-150"
                            >
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">storefront</span>
                                <span>Tanya Ketersediaan Produk</span>
                            </a>
                            <p class="font-body text-body-sm text-light-on-surface-variant">
                                Stok sedang habis. Hubungi unit usaha untuk informasi jadwal panen berikutnya.
                            </p>
                        @endif
                    </div>
                </div>
            </article>

        </div>
    </div>
@endsection

@section('compact-footer', 'true')
