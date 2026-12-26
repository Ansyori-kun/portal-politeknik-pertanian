@props([
    'eyebrow',
    'title',
    'subtitle' => null,
])

<section class="bg-light-primary text-light-on-primary py-section-sm">
    <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop flex flex-col gap-gutter-sm lg:gap-gutter-md">
        <div class="flex flex-col gap-gutter-sm">
            <span class="font-label text-label-md text-light-secondary-container uppercase">{{ $eyebrow }}</span>
            <h1 class="font-headline text-display-md-mobile lg:text-display-md text-light-on-primary text-balance">{{ $title }}</h1>
            @if ($subtitle)
                <p class="font-body text-body-lg text-light-on-primary-container max-w-prose">{{ $subtitle }}</p>
            @endif
        </div>

        {{ $slot }}
    </div>
</section>
