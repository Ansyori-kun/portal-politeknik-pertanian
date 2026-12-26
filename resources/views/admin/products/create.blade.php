@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('header_title', 'Tambah Produk')

@section('header_actions')
    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-lg text-light-on-surface hover:border-light-primary hover:text-light-primary transition-colors whitespace-nowrap">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <div class="max-w-4xl">
        @include('admin.products._form', [
            'product' => $product,
            'categories' => $categories,
            'statuses' => $statuses,
            'action' => route('admin.products.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Produk',
            'cancelUrl' => route('admin.products.index'),
        ])
    </div>
@endsection
