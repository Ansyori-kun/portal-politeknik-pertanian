@props([
    'product',
    'variant' => 'catalog',
])

@php
    $available = $product->status === \App\Models\Product::STATUS_AVAILABLE;
    $price = 'Rp '.number_format((float) $product->price, 0, ',', '.');
    $detailUrl = route('products.show', $product->slug);
@endphp

@if ($variant === 'home')
    <article {{ $attributes->merge(['class' => 'flex flex-col justify-between bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden h-full']) }}>
        <div>
            @if ($product->image_url)
                <img
                    src="{{ $product->image_url }}"
                    alt="{{ $product->name }}"
                    class="w-full h-52 object-cover"
                    loading="lazy"
                >
            @else
                <div class="w-full h-52 bg-light-surface-container flex items-center justify-center text-light-on-surface-variant" role="img" aria-label="Belum ada gambar untuk {{ $product->name }}">
                    <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">image</span>
                </div>
            @endif
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="font-label text-label-sm text-light-on-surface-variant uppercase">{{ $product->category }}</span>
                    <x-status-badge :status="$product->status" />
                </div>
                <h3 class="font-title text-title-lg text-light-on-surface">{{ $product->name }}</h3>
                <p class="font-body text-body-md text-light-on-surface-variant line-clamp-3">{{ $product->description }}</p>
            </div>
        </div>
        <footer class="px-gutter-lg py-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
            <span class="font-mono text-mono-md text-light-primary tabular-nums">{{ $price }} / {{ $product->unit }}</span>
            <a
                href="{{ $detailUrl }}"
                class="font-label text-label-lg text-light-secondary hover:text-light-primary transition-colors duration-150 whitespace-nowrap"
            >Lihat Detail</a>
        </footer>
    </article>
@else
    <article {{ $attributes->merge(['class' => 'group flex flex-col justify-between bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden h-full hover:border-light-secondary transition-colors duration-150']) }}>
        <div>
            <div class="relative overflow-hidden bg-light-surface-container">
                @if ($product->image_url)
                    <img
                        src="{{ $product->image_url }}"
                        alt="{{ $product->name }}"
                        class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-300 {{ $available ? '' : 'opacity-90' }}"
                        loading="lazy"
                    >
                @else
                    <div class="w-full h-56 flex items-center justify-center text-light-on-surface-variant" role="img" aria-label="Belum ada gambar untuk {{ $product->name }}">
                        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">image</span>
                    </div>
                @endif
                <div class="absolute top-3 right-3">
                    <x-status-badge :status="$product->status" overlay />
                </div>
            </div>
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                <span class="self-start inline-flex items-center px-gutter-sm py-gutter-xs rounded bg-light-surface-container text-light-on-surface-variant font-label text-label-sm uppercase">{{ $product->category }}</span>
                <h2 class="font-title text-title-lg text-light-on-surface group-hover:text-light-primary transition-colors">{{ $product->name }}</h2>
                <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">{{ $product->description }}</p>
            </div>
        </div>
        <footer class="px-gutter-lg py-gutter-md bg-light-surface-container-low/60 border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
            <div class="flex flex-col">
                <span class="font-mono text-mono-md font-medium tabular-nums {{ $available ? 'text-light-primary' : 'text-light-on-surface-variant' }}">{{ $price }}</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">per {{ $product->unit }}</span>
            </div>
            <a
                href="{{ $detailUrl }}"
                @class([
                    'inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm rounded font-label text-label-lg transition-colors duration-150 whitespace-nowrap',
                    'bg-light-primary text-light-on-primary hover:bg-light-primary-container' => $available,
                    'bg-light-surface-container-lowest text-light-primary border border-light-outline hover:bg-light-surface-container' => ! $available,
                ])
            >
                <span>Lihat Detail</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        </footer>
    </article>
@endif
