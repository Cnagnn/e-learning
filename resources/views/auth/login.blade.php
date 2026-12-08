@extends('layouts.app')

@section('title', 'Masuk — Lumina Learn')

@section('content')
    <div class="mx-auto w-full max-w-6xl px-5 py-12 sm:px-8 lg:py-20">
        <div class="grid overflow-hidden rounded-3xl border border-line bg-panel/60 lg:grid-cols-[.9fr_1.1fr]">
            <aside class="hidden flex-col justify-between bg-night p-10 text-cream lg:flex">
                <div class="flex items-center gap-2.5">
                    <svg viewBox="0 0 28 28" class="h-7 w-7" aria-hidden="true">
                        <rect width="28" height="28" rx="8" class="fill-cream"/>
                        <path d="M9 7.5v10.8c0 1.5 1.2 2.7 2.7 2.7H19" fill="none" class="stroke-night" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                    <span class="text-[15px] font-semibold tracking-tight">Lumina Learn</span>
                </div>

                <div>
                    <p class="font-serif text-[2rem] font-normal italic leading-snug">
                        “Belajar bukan tentang menonton semua video. Ini tentang urutan yang tepat.”
                    </p>
                    <p class="mt-6 max-w-xs text-sm leading-relaxed text-cream/60">
                        Satu akun, dua peran: admin menyusun materi, student menonton sesuai kurikulum.
                    </p>
                </div>

                <ul class="space-y-3 text-sm text-cream/70">
                    <li class="flex items-center gap-3">
                        <span class="h-1 w-1 rounded-full bg-cream/50" aria-hidden="true"></span>
                        Video lesson disimpan di penyimpanan privat
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="h-1 w-1 rounded-full bg-cream/50" aria-hidden="true"></span>
                        Course draft tidak tampil di katalog student
                    </li>
                </ul>
            </aside>

            <div class="p-6 sm:p-10 lg:p-14">
                <p class="text-[11px] font-medium uppercase tracking-[0.18em] text-muted">Masuk</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-[-0.03em] sm:text-4xl">Lanjutkan belajar.</h1>
                <p class="mt-3 max-w-sm text-sm leading-relaxed text-muted">
                    Gunakan akun yang diberikan admin. Setelah masuk, kamu diarahkan ke panel atau katalog sesuai peran.
                </p>

                @if ($errors->any())
                    <div id="login-error" class="mt-6 rounded-lg border border-clay/30 bg-clay/5 px-4 py-3 text-sm text-clay-text" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            required
                            autofocus
                            class="field"
                            placeholder="nama@lumina.test"
                            @if ($errors->any()) aria-describedby="login-error" @endif
                            @error('email') aria-invalid="true" @enderror
                        >
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium">Password</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            required
                            class="field"
                            placeholder="••••••••"
                            @if ($errors->any()) aria-describedby="login-error" @endif
                            @error('password') aria-invalid="true" @enderror
                        >
                    </div>

                    <label class="flex items-center gap-2.5 text-sm text-muted">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-line text-ink focus:ring-0">
                        Ingat saya di perangkat ini
                    </label>

                    <button type="submit" class="btn-primary w-full">Masuk</button>
                </form>

                <div class="mt-8 rounded-xl border border-line bg-sand/50 p-4">
                    <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-muted">Akun demo</p>
                    <dl class="mt-3 space-y-2 text-sm">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <dt class="font-medium">Admin</dt>
                            <dd class="font-mono text-xs text-muted">admin@lumina.test · password</dd>
                        </div>
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <dt class="font-medium">Student</dt>
                            <dd class="font-mono text-xs text-muted">student@lumina.test · password</dd>
                        </div>
                    </dl>
                </div>

                <p class="mt-6 text-xs text-muted">
                    Belum punya akun? Akun student disediakan oleh admin.
                    <a href="/admin/login" class="font-medium text-ink underline decoration-line underline-offset-4 hover:decoration-ink">Masuk sebagai admin</a>.
                </p>
            </div>
        </div>
    </div>
@endsection
