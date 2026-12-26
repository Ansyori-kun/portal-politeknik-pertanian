@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('header_title', 'Edit Produk')

@section('header_actions')
    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-lg text-light-on-surface hover:border-light-primary hover:text-light-primary transition-colors whitespace-nowrap">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <div class="max-w-4xl flex flex-col gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Edit Produk</span>
            <h2 class="font-headline text-headline-md text-light-on-surface">{{ $product->name }}</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Slug saat ini: <span class="font-mono text-light-on-surface">{{ $product->slug }}</span>. Slug akan diperbarui otomatis bila nama produk diubah.</p>
        </div>

        @include('admin.products._form', [
            'product' => $product,
            'categories' => $categories,
            'statuses' => $statuses,
            'action' => route('admin.products.update', $product),
            'method' => 'PUT',
            'submitLabel' => 'Perbarui Produk',
            'cancelUrl' => route('admin.products.index'),
        ])
    </div>
@endsection
