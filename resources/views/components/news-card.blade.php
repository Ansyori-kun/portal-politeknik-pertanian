@props([
    'news',
    'variant' => 'default',
])

@if ($variant === 'featured')
    <a
        href="{{ route('news.show', $news['slug']) }}"
        {{ $attributes->merge(['class' => 'group grid grid-cols-1 md:grid-cols-12 bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden hover:border-light-primary transition-colors duration-150']) }}
    >
        <div class="md:col-span-6 h-56 md:h-auto md:min-h-[260px] bg-light-surface-container">
            <img
                src="{{ asset($news['image']) }}"
                alt="{{ $news['image_alt'] ?? $news['title'] }}"
                class="w-full h-full object-cover"
                loading="lazy"
            >
        </div>
        <div class="md:col-span-6 p-gutter-lg flex flex-col justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-sm">
                <span class="font-body text-body-sm text-light-secondary">{{ $news['date_short'] }} • {{ $news['category'] }}</span>
                <h3 class="font-headline text-headline-md text-light-on-surface group-hover:text-light-primary transition-colors">{{ $news['title'] }}</h3>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $news['excerpt'] }}</p>
            </div>
            <span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary">
                <span>Baca Selengkapnya</span>
                <span class="material-symbols-outlined text-title-md transition-transform duration-150 group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
            </span>
        </div>
    </a>
@else
    <a
        href="{{ route('news.show', $news['slug']) }}"
        {{ $attributes->merge(['class' => 'group flex flex-col justify-between gap-gutter-sm bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg h-full hover:border-light-primary transition-colors duration-150']) }}
    >
        <header class="flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-sm text-light-secondary">{{ $news['category'] }}</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">{{ $news['date_short'] }}</span>
            </div>
            <h3 class="font-title text-title-lg text-light-on-surface group-hover:text-light-primary transition-colors">{{ $news['title'] }}</h3>
        </header>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $news['excerpt'] }}</p>
        <span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary">
            <span>Baca Selengkapnya</span>
            <span class="material-symbols-outlined text-title-md transition-transform duration-150 group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
        </span>
    </a>
@endif
