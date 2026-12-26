@props(['compact' => false])

@php
    use App\Data\PortalData;

    $campus = PortalData::campus();
    $adminUrl = route('login');

    $footerLinks = [
        ['label' => 'Profil Institusi', 'route' => 'profile'],
        ['label' => 'Program Studi', 'route' => 'study-programs'],
        ['label' => 'Fasilitas Kampus', 'route' => 'facilities'],
        ['label' => 'Berita & Pengumuman', 'route' => 'news.index'],
        ['label' => 'Produk Unit Usaha', 'route' => 'products.index'],
    ];
@endphp

@if ($compact)
    <footer class="bg-light-primary text-light-on-primary border-t border-light-primary-container">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop py-gutter-lg flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
            <p class="font-body text-body-sm text-light-on-primary-container text-center sm:text-left">
                © 2026 {{ $campus['name'] }}. Hak cipta dilindungi undang-undang.
            </p>
            <a
                href="{{ route('products.index') }}"
                class="font-label text-label-md text-light-secondary-container hover:underline"
            >Lihat Produk Lainnya</a>
        </div>
    </footer>
@else
    <footer class="bg-light-primary text-light-on-primary border-t border-light-primary-container">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop py-section-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
            <div class="md:col-span-5 flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                    <span class="w-10 h-10 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">eco</span>
                    </span>
                    <div>
                        <p class="font-headline text-title-lg text-light-on-primary">{{ $campus['name'] }}</p>
                        <p class="font-body text-body-sm text-light-on-primary-container">{{ $campus['tagline'] }}</p>
                    </div>
                </div>
                <p class="font-body text-body-md text-light-on-primary-container max-w-sm">
                    {{ $campus['address'] }}
                </p>
            </div>

            <div class="md:col-span-3 flex flex-col gap-gutter-sm">
                <h3 class="font-title text-title-md text-light-on-primary">Navigasi Portal</h3>
                <ul class="flex flex-col gap-gutter-xs">
                    @foreach ($footerLinks as $link)
                        <li>
                            <a
                                href="{{ route($link['route']) }}"
                                class="font-body text-body-md text-light-on-primary-container hover:text-light-on-primary transition-colors duration-150"
                            >{{ $link['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="md:col-span-4 flex flex-col gap-gutter-sm">
                <h3 class="font-title text-title-md text-light-on-primary">Hubungi Kami</h3>
                <p class="font-body text-body-md text-light-on-primary-container">
                    Email: <a href="mailto:{{ $campus['email'] }}" class="hover:text-light-on-primary transition-colors">{{ $campus['email'] }}</a>
                </p>
                <p class="font-body text-body-md text-light-on-primary-container tabular-nums">
                    Telepon: {{ $campus['phone'] }}
                </p>
                <p class="font-body text-body-md text-light-on-primary-container">
                    Jam Layanan: {{ $campus['hours'] }}
                </p>
            </div>
        </div>

        <div class="border-t border-light-primary-container">
            <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
                <p class="font-body text-body-sm text-light-on-primary-container text-center sm:text-left">
                    © 2026 {{ $campus['name'] }}. Hak cipta dilindungi undang-undang.
                </p>
                <a
                    href="{{ $adminUrl }}"
                    class="font-label text-label-md text-light-secondary-container hover:underline"
                >Portal Admin Kampus</a>
            </div>
        </div>
    </footer>
@endif
