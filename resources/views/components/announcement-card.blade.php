@props([
    'announcement',
    'variant' => 'list',
    'showExcerpt' => false,
])

@if ($variant === 'card')
    <a
        href="{{ route('announcements.show', $announcement['slug']) }}"
        {{ $attributes->merge(['class' => 'group flex flex-col justify-between gap-gutter-md bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg h-full hover:border-light-primary transition-colors duration-150']) }}
    >
        <div class="flex flex-col gap-gutter-sm">
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-light-secondary">
                    @if ($announcement['is_new'])
                        <span class="inline-block w-2 h-2 rounded-full bg-light-secondary" aria-hidden="true"></span>
                    @endif
                    <span class="tabular-nums">{{ $announcement['date_short'] }}</span>
                </span>
                <span class="font-label text-label-sm text-light-on-surface-variant uppercase">• {{ $announcement['category'] }}</span>
                @if ($announcement['is_new'])
                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Baru</span>
                @endif
            </div>
            <h2 class="font-headline text-headline-md text-light-on-surface group-hover:text-light-primary transition-colors">{{ $announcement['title'] }}</h2>
        </div>

        @if ($showExcerpt)
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $announcement['excerpt'] }}</p>
        @endif

        <span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary">
            <span>Baca Pengumuman</span>
            <span class="material-symbols-outlined text-title-md transition-transform duration-150 group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
        </span>
    </a>
@else
    <a
        href="{{ route('announcements.show', $announcement['slug']) }}"
        {{ $attributes->merge(['class' => 'group flex flex-col gap-gutter-xs py-gutter-md first:pt-0 last:pb-0']) }}
    >
        <span class="inline-flex items-center gap-gutter-sm font-label text-label-sm {{ $announcement['is_new'] ? 'text-light-secondary' : 'text-light-on-surface-variant' }}">
            @if ($announcement['is_new'])
                <span class="inline-block w-2 h-2 rounded-full bg-light-secondary" aria-hidden="true"></span>
            @endif
            <span class="tabular-nums">{{ $announcement['date_short'] }}</span>
        </span>
        <span class="font-title text-title-md text-light-on-surface group-hover:text-light-primary transition-colors">{{ $announcement['title'] }}</span>
        @if ($showExcerpt)
            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $announcement['excerpt'] }}</span>
        @endif
    </a>
@endif
