@props([
    'program',
    'variant' => 'image',
])

@if ($variant === 'icon')
    <article {{ $attributes->merge(['class' => 'flex flex-col justify-between gap-gutter-md bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg h-full']) }}>
        <div class="flex flex-col gap-gutter-sm">
            <div class="w-11 h-11 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $program['icon'] }}</span>
            </div>
            <span class="font-label text-label-sm text-light-secondary">{{ $program['level'] }} • AKREDITASI {{ strtoupper($program['accreditation']) }}</span>
            <h3 class="font-title text-title-lg text-light-on-surface">{{ $program['name'] }}</h3>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $program['description'] }}</p>
        </div>
        <a
            href="{{ route('study-programs') }}#prodi-{{ $program['slug'] }}"
            class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-150"
        >
            <span>Detail Program</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
        </a>
    </article>
@else
    <article
        id="prodi-{{ $program['slug'] }}"
        {{ $attributes->merge(['class' => 'flex flex-col bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden h-full scroll-mt-24']) }}
    >
        <img
            src="{{ asset($program['image']) }}"
            alt="{{ $program['image_alt'] }}"
            class="w-full h-48 object-cover"
            loading="lazy"
        >
        <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-sm text-light-secondary">{{ $program['level'] }} • {{ strtoupper($program['accreditation']) }}</span>
                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $program['duration'] }}</span>
            </div>
            <h2 class="font-title text-title-lg text-light-on-surface">{{ $program['name'] }}</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $program['description'] }}</p>
        </div>
    </article>
@endif
