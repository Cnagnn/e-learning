<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f3ec">
    <meta name="description" content="@yield('description', 'Lumina Learn — platform e-learning sederhana untuk course berbasis video.')">
    <title>@yield('title', 'Lumina Learn — belajar dengan urutan yang jelas')</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <script>
        (function () {
            var theme = 'system';
            try { theme = localStorage.getItem('lumina-theme') || 'system'; } catch (error) {}
            if (['light', 'dark', 'system'].indexOf(theme) === -1) theme = 'system';
            var dark = theme === 'dark' || (theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', dark);
            document.documentElement.dataset.theme = theme;
            document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
    <a href="#konten" class="sr-only rounded-full bg-ink px-4 py-2 text-paper focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50">
        Lewati ke konten
    </a>

    <header class="sticky top-0 z-30 border-b border-line/80 bg-paper/90 backdrop-blur">
        <div class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between gap-4 px-5 sm:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="Lumina Learn, ke beranda">
                <svg viewBox="0 0 28 28" class="h-7 w-7 text-ink" aria-hidden="true">
                    <rect width="28" height="28" rx="8" fill="currentColor"/>
                    <path d="M9 7.5v10.8c0 1.5 1.2 2.7 2.7 2.7H19" fill="none" class="stroke-paper" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
                <span class="hidden text-[15px] font-semibold tracking-tight min-[360px]:inline">Lumina Learn</span>
            </a>

            <div class="flex items-center gap-2 sm:gap-3">
                @include('partials.theme-toggle')

                <nav class="flex items-center gap-2 sm:gap-4" aria-label="Navigasi utama">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="/admin" class="rounded-full px-3 py-1.5 text-sm font-medium text-ink transition hover:bg-sand/70">Panel admin</a>
                            <a href="{{ route('courses.index') }}" class="hidden rounded-full px-3 py-1.5 text-sm text-muted transition hover:bg-sand/70 hover:text-ink sm:block">Lihat katalog</a>
                        @else
                            <a href="{{ route('courses.index') }}" class="rounded-full px-3 py-1.5 text-sm font-medium text-ink transition hover:bg-sand/70">Katalog</a>
                        @endif

                        <span class="hidden text-sm text-muted md:block">{{ auth()->user()->name }}</span>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-full border border-line px-3.5 py-1.5 text-sm text-muted transition hover:border-ink/30 hover:text-ink">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary !px-4 !py-2">Masuk</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <main id="konten" class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-20 border-t border-line">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-2 px-5 py-8 text-xs text-muted sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p>&copy; {{ date('Y') }} Lumina Learn. Proyek demonstrasi technical assessment.</p>
            <p>Laravel · Filament · MariaDB</p>
        </div>
    </footer>
</body>
</html>
