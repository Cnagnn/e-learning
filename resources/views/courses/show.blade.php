@extends('layouts.app')

@section('title', $course->title.' — Lumina Learn')

@section('content')
    <section class="mx-auto w-full max-w-6xl px-5 pb-8 pt-10 sm:px-8 lg:pt-14">
        <a href="{{ route('courses.index') }}" class="inline-flex items-center gap-2 text-sm text-muted transition hover:text-ink">
            <svg viewBox="0 0 16 16" class="h-3.5 w-3.5" fill="none" aria-hidden="true">
                <path d="M13 8H3M7 4 3 8l4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Katalog
        </a>

        @if (auth()->user()->isAdmin() && ! $course->isPublished())
            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-clay/30 bg-clay/5 px-4 py-3 text-sm">
                <p class="text-clay-text">Course ini masih draft. Student tidak bisa membuka halaman ini.</p>
                <a
                    href="{{ \App\Filament\Resources\Courses\CourseResource::getUrl('edit', ['record' => $course]) }}"
                    class="font-medium text-ink underline decoration-clay/40 underline-offset-4 hover:decoration-ink"
                >
                    Edit di panel admin
                </a>
            </div>
        @endif

        <div class="mt-8 grid gap-10 lg:grid-cols-[1.25fr_.75fr]">
            <div>
                <p class="text-[11px] font-medium uppercase tracking-[0.18em] text-muted">Course</p>
                <h1 class="mt-3 text-balance text-3xl font-semibold leading-[1.1] tracking-[-0.035em] sm:text-5xl">
                    {{ $course->title }}
                </h1>
                <p class="mt-5 max-w-2xl text-base leading-relaxed text-muted">{{ $course->description }}</p>

                <div class="mt-8 flex flex-wrap gap-3">
                    @if ($firstLesson)
                        <a href="{{ route('courses.lessons.show', [$course, $firstLesson]) }}" class="btn-primary">
                            Mulai belajar
                            <svg viewBox="0 0 16 16" class="h-4 w-4" fill="none" aria-hidden="true">
                                <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    @else
                        <span class="btn-primary cursor-not-allowed opacity-50">Belum ada lesson</span>
                    @endif
                    <a href="#kurikulum" class="btn-ghost">Lihat kurikulum</a>
                </div>
            </div>

            <aside class="h-fit rounded-2xl border border-line bg-panel/60 p-6">
                <p class="text-[11px] font-medium uppercase tracking-[0.18em] text-muted">Ringkasan</p>
                <dl class="mt-4 space-y-4 text-sm">
                    <div class="flex items-center justify-between gap-4 border-b border-line/70 pb-4">
                        <dt class="text-muted">Jumlah lesson</dt>
                        <dd class="font-medium">{{ $course->lessons->count() }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-line/70 pb-4">
                        <dt class="text-muted">Total durasi</dt>
                        <dd class="font-medium">
                            @php($duration = $course->totalDuration())
                            {{ $duration > 0 ? \App\Models\Lesson::formatDuration($duration) : '—' }}
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-line/70 pb-4">
                        <dt class="text-muted">Status</dt>
                        <dd>
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-medium {{ $course->isPublished() ? 'bg-moss/10 text-moss' : 'bg-sand text-muted' }}">
                                <span class="h-1 w-1 rounded-full {{ $course->isPublished() ? 'bg-moss' : 'bg-muted' }}" aria-hidden="true"></span>
                                {{ $course->status->getLabel() }}
                            </span>
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-muted">Akses video</dt>
                        <dd class="font-medium">Privat</dd>
                    </div>
                </dl>
            </aside>
        </div>
    </section>

    <section id="kurikulum" class="mx-auto w-full max-w-6xl px-5 py-10 sm:px-8">
        <div class="flex items-end justify-between gap-4 border-b border-line pb-4">
            <div>
                <p class="text-[11px] font-medium uppercase tracking-[0.18em] text-muted">Kurikulum</p>
                <h2 class="mt-2 text-xl font-semibold tracking-tight">Ikuti sesuai urutan</h2>
            </div>
            <p class="text-xs text-muted">{{ $course->lessons->count() }} lesson</p>
        </div>

        <ol class="divide-y divide-line border-b border-line">
            @forelse ($course->lessons as $lesson)
                <li>
                    <a
                        href="{{ route('courses.lessons.show', [$course, $lesson]) }}"
                        class="group flex items-center gap-4 py-4 transition sm:gap-6"
                    >
                        <span class="w-8 font-serif text-lg italic text-muted" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>

                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-medium transition group-hover:text-cobalt">{{ $lesson->title }}</span>
                            <span class="mt-1 block truncate text-xs text-muted">{{ $lesson->description }}</span>
                        </span>

                        <span class="flex shrink-0 items-center gap-3 text-xs text-muted">
                            @if (! $lesson->isReady())
                                <span class="hidden rounded-full bg-sand px-2.5 py-1 text-[10px] font-medium text-muted sm:inline">Video menyusul</span>
                            @endif
                            <span class="hidden w-10 text-right sm:inline">{{ $lesson->formattedDuration() ?? '—' }}</span>
                            <span class="flex h-8 w-8 items-center justify-center rounded-full border border-line bg-panel/60 transition group-hover:border-ink group-hover:bg-ink group-hover:text-paper">
                                <svg viewBox="0 0 16 16" class="h-3.5 w-3.5 translate-x-px" fill="currentColor" aria-hidden="true">
                                    <path d="M5 3.5v9l7-4.5-7-4.5Z"/>
                                </svg>
                            </span>
                        </span>
                    </a>
                </li>
            @empty
                <li class="py-10 text-center text-sm text-muted">Belum ada lesson pada course ini.</li>
            @endforelse
        </ol>
    </section>
@endsection
