<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin — Portal Politeknik Pertanian Nusantara</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface font-body text-light-on-surface antialiased">
    <main class="min-h-screen flex flex-col items-center justify-center px-page-margin-mobile md:px-page-margin-desktop py-section-sm bg-[radial-gradient(circle_at_top,_#1b4332_0%,_#0f2a1f_55%,_#0a1c15_100%)]">
        <div class="w-full max-w-md flex flex-col gap-gutter-lg">
            <a href="{{ route('home') }}" class="flex items-center justify-center gap-gutter-sm text-light-on-primary" aria-label="Kembali ke beranda Politeknik Pertanian Nusantara">
                <span class="material-symbols-outlined text-[32px]" aria-hidden="true">eco</span>
                <span class="flex flex-col leading-none text-left">
                    <span class="font-label text-label-md uppercase tracking-wider text-light-on-primary/70">Politeknik Pertanian</span>
                    <span class="font-headline text-headline-sm">Nusantara</span>
                </span>
            </a>

            <section class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant/60 shadow-lg p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg" aria-labelledby="login-title">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md uppercase tracking-wider text-light-secondary">Portal Admin Kampus</span>
                    <h1 id="login-title" class="font-headline text-headline-md text-light-on-surface">Masuk ke Dashboard</h1>
                    <p class="font-body text-body-md text-light-on-surface-variant">Khusus admin dan editor Politeknik Pertanian Nusantara.</p>
                </div>

                @if (session('status'))
                    <div role="status" class="rounded-md bg-light-secondary-container text-light-on-secondary-container px-gutter-md py-gutter-sm font-body text-body-md">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-gutter-md" novalidate>
                    @csrf

                    <div class="flex flex-col gap-gutter-xs">
                        <label for="email" class="font-label text-label-lg text-light-on-surface">Email</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-gutter-md top-1/2 -translate-y-1/2 text-light-on-surface-variant text-[20px]" aria-hidden="true">mail</span>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="nama@poltani-nusantara.ac.id"
                                @class([
                                    'w-full rounded-md border bg-light-surface-container-lowest pl-11 pr-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/60 focus:border-light-secondary focus:outline-none focus:ring-2 focus:ring-light-secondary/30',
                                    'border-light-error' => $errors->has('email'),
                                    'border-light-outline-variant' => ! $errors->has('email'),
                                ])
                                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                            >
                        </div>
                        @error('email')
                            <p id="email-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-gutter-xs" x-data="{ show: false }">
                        <label for="password" class="font-label text-label-lg text-light-on-surface">Password</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-gutter-md top-1/2 -translate-y-1/2 text-light-on-surface-variant text-[20px]" aria-hidden="true">lock</span>
                            <input
                                id="password"
                                name="password"
                                :type="show ? 'text' : 'password'"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                @class([
                                    'w-full rounded-md border bg-light-surface-container-lowest pl-11 pr-12 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/60 focus:border-light-secondary focus:outline-none focus:ring-2 focus:ring-light-secondary/30',
                                    'border-light-error' => $errors->has('password'),
                                    'border-light-outline-variant' => ! $errors->has('password'),
                                ])
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                            >
                            <button
                                type="button"
                                class="absolute right-gutter-sm top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-9 h-9 rounded text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low transition-colors"
                                @click="show = ! show"
                                :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
                                :aria-pressed="show.toString()"
                            >
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true" x-text="show ? 'visibility_off' : 'visibility'">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="inline-flex items-center gap-gutter-sm font-body text-body-md text-light-on-surface-variant cursor-pointer select-none">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="w-4 h-4 rounded border-light-outline-variant text-light-secondary focus:ring-light-secondary" />
                        Ingat saya di perangkat ini
                    </label>

                    <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm w-full px-gutter-lg py-3 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150">
                        <span>Masuk</span>
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                    </button>
                </form>

                <div class="border-t border-light-outline-variant/60 pt-gutter-md flex items-center justify-between gap-gutter-md">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-secondary hover:text-light-primary transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </section>

            <p class="text-center font-body text-body-sm text-light-on-primary/60">&copy; {{ date('Y') }} Politeknik Pertanian Nusantara. Akses terbatas untuk pengelola portal.</p>
        </div>
    </main>
</body>
</html>
