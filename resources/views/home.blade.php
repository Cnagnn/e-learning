@extends('layouts.app')

@section('title', 'Lumina Learn — belajar dengan urutan yang jelas')

@section('content')
    <section class="mx-auto w-full max-w-6xl px-5 pb-10 pt-14 sm:px-8 lg:pt-24">
        <div class="grid items-center gap-14 lg:grid-cols-[1.08fr_.92fr]">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full border border-line bg-panel/50 px-3 py-1 text-[11px] font-medium uppercase tracking-[0.18em] text-muted">
                    <span class="h-1.5 w-1.5 rounded-full bg-clay" aria-hidden="true"></span>
                    Platform belajar · versi demo
                </p>

                <h1 class="mt-6 max-w-xl text-balance text-[2.9rem] font-semibold leading-[1.02] tracking-[-0.04em] sm:text-6xl lg:text-[4.2rem]">
                    Belajar <span class="font-serif font-normal italic text-cobalt">terstruktur</span>, satu lesson setiap kali.
                </h1>

                <p class="mt-6 max-w-md text-base leading-relaxed text-muted">
                    Katalog course dengan materi video, disusun berurutan oleh admin.
                    Student tinggal memilih course, membuka lesson, dan menonton tanpa distraksi.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('login') }}" class="btn-primary">
                        Masuk ke kelas
                        <svg viewBox="0 0 16 16" class="h-4 w-4" fill="none" aria-hidden="true">
                            <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                    <a href="#cara-kerja" class="btn-ghost">Cara kerjanya</a>
                </div>

                <dl class="mt-12 grid max-w-md grid-cols-3 gap-4 border-t border-line pt-6">
                    <div>
                        <dt class="text-[11px] uppercase tracking-[0.16em] text-muted">Course</dt>
                        <dd class="mt-1 text-2xl font-semibold tracking-tight">{{ $courseCount }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] uppercase tracking-[0.16em] text-muted">Lesson</dt>
                        <dd class="mt-1 text-2xl font-semibold tracking-tight">{{ $lessonCount }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] uppercase tracking-[0.16em] text-muted">Akses video</dt>
                        <dd class="mt-1 text-2xl font-semibold tracking-tight">Privat</dd>
                    </div>
                </dl>
            </div>

            <div class="relative">
                <div class="absolute -left-8 -top-8 h-28 w-28 rounded-full bg-clay/15 blur-2xl" aria-hidden="true"></div>

                <div class="relative rounded-2xl border border-line bg-panel/70 p-6 shadow-[0_24px_60px_-32px_rgba(25,27,31,.45)]">
                    <div class="flex items-center justify-between border-b border-line pb-4">
                        <p class="text-[11px] font-medium uppercase tracking-[0.18em] text-muted">Silabus demo</p>
                        <span class="rounded-full bg-sand px-2.5 py-1 text-[11px] font-medium text-ink">{{ $courseCount }} course</span>
                    </div>

                    <ul class="divide-y divide-line/70">
                        @forelse ($courses as $index => $course)
                            <li>
                                <a href="{{ route('login') }}" class="group flex items-start gap-4 py-4">
                                    <span class="mt-0.5 font-serif text-lg italic text-muted">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="flex-1">
                                        <span class="block text-sm font-medium leading-snug transition group-hover:text-cobalt">{{ $course->title }}</span>
                                        <span class="mt-1 block text-xs text-muted">{{ $course->lessons_count }} lesson · video</span>
                                    </span>
                                    <svg viewBox="0 0 16 16" class="mt-1 h-4 w-4 text-muted transition group-hover:translate-x-0.5 group-hover:text-cobalt" fill="none" aria-hidden="true">
                                        <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            </li>
                        @empty
                            <li class="py-6 text-sm text-muted">Belum ada course yang dipublikasikan.</li>
                        @endforelse
                    </ul>

                    <div class="mt-2 flex items-center justify-between border-t border-line pt-4 text-xs text-muted">
                        <span>Video disimpan privat</span>
                        <a href="{{ route('login') }}" class="font-medium text-ink underline decoration-line underline-offset-4 hover:decoration-ink">Masuk untuk membuka</a>
                    </div>
                </div>

                <p class="mt-4 text-center text-[11px] text-muted">Akun demo tersedia di halaman masuk.</p>
            </div>
        </div>
    </section>

    <section id="cara-kerja" class="mx-auto w-full max-w-6xl px-5 py-16 sm:px-8">
        <div class="grid gap-10 border-t border-line pt-10 sm:grid-cols-3">
            @foreach ([
                ['01', 'Admin menyusun', 'Kelola course, urutkan lesson, dan unggah video dari satu panel Filament.'],
                ['02', 'Student menonton', 'Katalog hanya menampilkan course published. Setiap lesson punya halaman pemutar sendiri.'],
                ['03', 'Video tetap privat', 'File tidak bisa diakses langsung; server memeriksa sesi dan role sebelum mengirim video.'],
            ] as [$number, $title, $copy])
                <div>
                    <p class="font-serif text-2xl italic text-muted">{{ $number }}</p>
                    <h2 class="mt-3 text-base font-semibold tracking-tight">{{ $title }}</h2>
                    <p class="mt-2 max-w-xs text-sm leading-relaxed text-muted">{{ $copy }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection
