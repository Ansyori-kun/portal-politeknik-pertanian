<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Resmi Politeknik Pertanian Nusantara')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Politeknik Pertanian Nusantara: profil kampus, program studi, fasilitas, berita, pengumuman, dan katalog produk unit usaha kampus.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface font-body text-light-on-surface antialiased">
    <div class="min-h-screen flex flex-col">
        <x-navbar />

        <main class="flex-1">
            @yield('content')
        </main>

        @hasSection('compact-footer')
            <x-footer compact />
        @else
            <x-footer />
        @endif
    </div>

    @stack('scripts')
</body>
</html>
