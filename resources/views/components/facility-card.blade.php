@props(['facility'])

<article {{ $attributes->merge(['class' => 'flex flex-col bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden h-full']) }}>
    <img
        src="{{ asset($facility['image']) }}"
        alt="{{ $facility['image_alt'] }}"
        class="w-full h-64 object-cover"
        loading="lazy"
    >
    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
        <span class="font-label text-label-sm text-light-secondary uppercase">{{ $facility['category'] }}</span>
        <h2 class="font-headline text-headline-md text-light-on-surface">{{ $facility['name'] }}</h2>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility['description'] }}</p>
    </div>
</article>
