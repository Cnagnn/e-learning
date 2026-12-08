@extends('layouts.app')

@section('title', 'Katalog course — Lumina Learn')

@section('content')
    <section class="mx-auto w-full max-w-6xl px-5 pb-6 pt-12 sm:px-8 lg:pt-16">
        <div class="flex flex-col gap-8 border-b border-line pb-8 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-[11px] font-medium uppercase tracking-[0.18em] text-muted">Katalog</p>
                <h1 class="mt-3 max-w-lg text-balance text-3xl font-semibold tracking-[-0.035em] sm:text-5xl">
                    Course yang bisa kamu mulai hari ini.
                </h1>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-muted">
                    {{ $courses->count() }} course tersedia. Pilih satu, lalu ikuti lesson-nya secara berurutan.
                </p>
            </div>

            <form method="GET" action="{{ route('courses.index') }}" class="flex w-full max-w-sm items-end gap-2">
                <div class="flex-1">
                    <label for="q" class="mb-1.5 block text-sm font-medium">Cari course</label>
                    <input
                        id="q"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        class="field"
                        placeholder="Misalnya: web, desain, data"
                    >
                </div>
                <button type="submit" class="btn-primary shrink-0">Cari</button>
            </form>
        </div>

        @if ($search !== '')
            <div class="mt-6 flex flex-wrap items-center gap-3 text-sm text-muted">
                <span>Hasil untuk “{{ $search }}”: {{ $courses->count() }} course.</span>
                <a href="{{ route('courses.index') }}" class="font-medium text-ink underline decoration-line underline-offset-4 hover:decoration-ink">Hapus filter</a>
            </div>
        @endif
    </section>

    <section class="mx-auto w-full max-w-6xl px-5 pb-10 sm:px-8">
        @if ($courses->isEmpty())
            <div class="rounded-2xl border border-dashed border-line bg-panel/40 px-6 py-16 text-center">
                <p class="font-serif text-2xl italic text-muted">Belum ada course yang cocok.</p>
                <p class="mt-2 text-sm text-muted">Coba kata kunci lain atau kembali ke seluruh katalog.</p>
                <a href="{{ route('courses.index') }}" class="btn-ghost mt-6">Lihat semua course</a>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($courses as $course)
                    @php
                        $blob = match ($course->accent()) {
                            'clay' => 'bg-clay',
                            'moss' => 'bg-moss',
                            default => 'bg-cobalt',
                        };
                        $duration = (int) $course->lessons_sum_duration_seconds;
                    @endphp

                    <a
                        href="{{ route('courses.show', $course) }}"
                        class="group flex flex-col overflow-hidden rounded-2xl border border-line bg-panel/60 transition duration-200 hover:-translate-y-0.5 hover:border-ink/25 hover:shadow-[0_20px_50px_-28px_rgba(25,27,31,.5)]"
                    >
                        <div class="relative aspect-[16/10] overflow-hidden bg-night">
                            <div class="absolute -right-12 -top-14 h-44 w-44 rounded-full {{ $blob }} opacity-70 blur-2xl transition duration-500 group-hover:scale-110" aria-hidden="true"></div>
                            <div class="absolute inset-x-5 top-5 flex items-center justify-between">
                                <span class="text-[10px] uppercase tracking-[0.2em] text-cream/60">Course</span>
                                <span class="rounded-full border border-cream/20 bg-night px-2.5 py-1 text-[10px] uppercase tracking-[0.12em] text-cream">
                                    {{ $course->lessons_count }} lesson
                                </span>
                            </div>
                            <span class="absolute bottom-3 left-5 font-serif text-6xl italic leading-none text-cream/90" aria-hidden="true">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div class="absolute bottom-5 right-5 h-px w-16 bg-cream/25" aria-hidden="true"></div>
                        </div>

                        <div class="flex flex-1 flex-col p-5">
                            <h2 class="text-lg font-semibold leading-snug tracking-tight transition group-hover:text-cobalt">
                                {{ $course->title }}
                            </h2>
                            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-muted">{{ $course->description }}</p>

                            <div class="mt-auto flex items-center justify-between pt-5 text-xs text-muted">
                                <span>{{ $duration > 0 ? \App\Models\Lesson::formatDuration($duration) : 'Video menyusul' }}</span>
                                <span class="inline-flex items-center gap-1.5 font-medium text-ink">
                                    Buka course
                                    <svg viewBox="0 0 16 16" class="h-3.5 w-3.5 transition group-hover:translate-x-0.5" fill="none" aria-hidden="true">
                                        <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection
