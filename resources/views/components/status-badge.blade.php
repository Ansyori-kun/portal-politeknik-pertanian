@props([
    'status' => 'Tersedia',
    'overlay' => false,
])

@php
    $available = $status === 'Tersedia';
@endphp

<span
    role="status"
    @class([
        'inline-flex items-center gap-1 px-gutter-sm py-gutter-xs rounded-full font-label text-label-sm whitespace-nowrap',
        'bg-light-secondary-container text-light-on-secondary-container' => $available,
        'bg-light-error-container text-light-on-error-container' => ! $available,
        'border border-light-secondary/20' => $overlay && $available,
        'border border-light-error/20' => $overlay && ! $available,
    ])
>
    @if ($overlay)
        <span class="material-symbols-outlined text-label-md" aria-hidden="true">{{ $available ? 'check_circle' : 'inventory_2' }}</span>
    @endif
    <span>{{ $status }}</span>
</span>
