@extends('layouts.admin')

@section('title', 'Kelola Produk')
@section('header_title', 'Kelola Produk')

@section('header_actions')
    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-sm sm:px-gutter-md py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150 whitespace-nowrap">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        <span>Tambah Produk</span>
    </a>
@endsection

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        {{-- Pencarian & ringkasan --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
            <form method="GET" action="{{ route('admin.products.index') }}" role="search" class="flex flex-col sm:flex-row sm:items-center gap-gutter-sm flex-1 max-w-xl">
                <div class="relative flex-1">
                    <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                    <input
                        id="product-search"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        aria-label="Cari produk berdasarkan nama, kategori, atau slug"
                        placeholder="Cari nama produk atau kategori..."
                        class="w-full pl-10 pr-4 py-gutter-sm rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-body text-body-md placeholder:text-light-on-surface-variant/60 focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none"
                    >
                </div>
                <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-lg text-light-on-surface hover:border-light-primary transition-colors whitespace-nowrap">
                    <span>Cari</span>
                </button>
                @if ($search !== '')
                    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-sm py-gutter-sm rounded font-label text-label-lg text-light-secondary hover:text-light-primary transition-colors whitespace-nowrap">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">restart_alt</span>
                        <span>Reset</span>
                    </a>
                @endif
            </form>

            <span class="font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap" aria-live="polite">
                @if ($products->total() > 0)
                    Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }} dari {{ $products->total() }} produk
                @else
                    0 produk
                @endif
            </span>
        </div>

        {{-- Tabel produk --}}
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <caption class="sr-only">Daftar produk Unit Usaha Kampus</caption>
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Gambar</th>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Nama Produk</th>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Kategori</th>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Harga</th>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Stok</th>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status</th>
                        <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-gutter-md py-gutter-sm">
                                <div class="w-14 h-14 rounded overflow-hidden bg-light-surface-container flex items-center justify-center shrink-0">
                                    @if ($product->image_url)
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover" loading="lazy">
                                    @else
                                        <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant" aria-hidden="true">image</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-gutter-md py-gutter-sm min-w-48">
                                <span class="block font-title text-title-md text-light-on-surface">{{ $product->name }}</span>
                                <span class="block font-mono text-body-sm text-light-on-surface-variant">{{ $product->slug }}</span>
                            </td>
                            <td class="px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface-variant whitespace-nowrap">{{ $product->category }}</td>
                            <td class="px-gutter-md py-gutter-sm font-mono text-mono-md text-light-on-surface whitespace-nowrap tabular-nums">
                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                <span class="text-light-on-surface-variant">/ {{ $product->unit }}</span>
                            </td>
                            <td class="px-gutter-md py-gutter-sm font-mono text-mono-md text-light-on-surface whitespace-nowrap tabular-nums">{{ $product->stock }} unit</td>
                            <td class="px-gutter-md py-gutter-sm whitespace-nowrap">
                                <x-status-badge :status="$product->status" />
                            </td>
                            <td class="px-gutter-md py-gutter-sm">
                                <div class="flex items-center justify-end gap-gutter-xs">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-lg text-light-on-surface hover:border-light-primary hover:text-light-primary transition-colors" aria-label="Edit {{ $product->name }}">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        <span>Edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" x-data @submit="if (! confirm('Hapus produk ini? Tindakan ini tidak dapat dibatalkan.')) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded border border-light-error/30 bg-light-surface-container-lowest font-label text-label-lg text-light-error hover:bg-light-error-container transition-colors" aria-label="Hapus {{ $product->name }}">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-gutter-xl py-section-sm text-center">
                                <div class="flex flex-col items-center gap-gutter-xs">
                                    <span class="material-symbols-outlined text-headline-lg text-light-on-surface-variant" aria-hidden="true">{{ $search !== '' ? 'search_off' : 'inventory_2' }}</span>
                                    @if ($search !== '')
                                        <p class="font-body text-body-md text-light-on-surface-variant">Tidak ada produk yang cocok dengan pencarian &ldquo;{{ $search }}&rdquo;.</p>
                                        <a href="{{ route('admin.products.index') }}" class="mt-gutter-xs font-label text-label-lg text-light-secondary hover:text-light-primary transition-colors">Tampilkan Semua Produk</a>
                                    @else
                                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada produk. Tambahkan produk pertama Unit Usaha Kampus.</p>
                                        <a href="{{ route('admin.products.create') }}" class="mt-gutter-xs inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-secondary hover:text-light-primary transition-colors">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                                            <span>Tambah Produk</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $products->links('components.pagination') }}
    </div>
@endsection
