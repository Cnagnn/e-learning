@extends('layouts.app')

@section('title', $lesson->title.' — '.$course->title)

@section('content')
    <div class="mx-auto w-full max-w-6xl px-5 py-8 sm:px-8 lg:py-10">
        <nav class="flex flex-wrap items-center gap-2 text-sm text-muted" aria-label="Breadcrumb">
            <a href="{{ route('courses.index') }}" class="transition hover:text-ink">Katalog</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('courses.show', $course) }}" class="max-w-[16rem] truncate transition hover:text-ink">{{ $course->title }}</a>
        </nav>

        @if (auth()->user()->isAdmin())
            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 rounded-lg border border-line bg-panel/60 px-4 py-2.5 text-xs text-muted">
                <span>Mode pratinjau admin{{ $course->isPublished() ? '' : ' — course masih draft' }}.</span>
                <a
                    href="{{ \App\Filament\Resources\Courses\CourseResource::getUrl('edit', ['record' => $course]) }}"
                    class="font-medium text-ink underline decoration-line underline-offset-4 hover:decoration-ink"
                >
                    Kelola course
                </a>
            </div>
        @endif

        <div class="mt-6 grid gap-8 lg:grid-cols-[minmax(0,1fr)_340px]">
            <div class="min-w-0">
                <div class="overflow-hidden rounded-2xl border border-line bg-night">
                    @if ($lesson->isReady())
                        <div class="relative" data-video-shell>
                            <video
                                controls
                                playsinline
                                preload="metadata"
                                class="aspect-video w-full bg-night text-cream"
                                aria-label="Video lesson: {{ $lesson->title }}"
                                data-video-player
                            >
                                <source src="{{ route('lessons.video', $lesson) }}" type="{{ $lesson->video_mime ?: 'video/mp4' }}">
                                Browser kamu tidak mendukung pemutaran video.
                            </video>

                            <div
                                data-video-error
                                role="alert"
                                style="display: none"
                                class="absolute inset-0 aspect-video flex-col items-center justify-center gap-3 bg-night px-6 text-center"
                            >
                                <p class="text-sm font-medium text-cream">Video gagal dimuat</p>
                                <p class="max-w-xs text-xs leading-relaxed text-cream/60">
                                    Koneksi terputus atau file tidak dapat diputar. Coba muat ulang video.
                                </p>
                                <button
                                    type="button"
                                    data-video-retry
                                    class="rounded-full border border-cream/25 px-4 py-1.5 text-xs font-medium text-cream transition hover:border-cream/50 hover:bg-cream/10"
                                >
                                    Coba lagi
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="flex aspect-video flex-col items-center justify-center gap-4 px-6 text-center">
                            <span class="flex h-12 w-12 items-center justify-center rounded-full border border-cream/20 text-cream/60">
                                <svg viewBox="0 0 24 24" class="h-5 w-5 translate-x-px" fill="currentColor" aria-hidden="true">
                                    <path d="M8 5.5v13l11-6.5L8 5.5Z"/>
                                </svg>
                            </span>
                            <div>
                                @if ($lesson->video_status === \App\Enums\LessonStatus::Failed)
                                    <p class="text-sm font-medium text-cream">Video gagal diproses</p>
                                    <p class="mt-1 text-xs text-cream/60">
                                        File video tidak dapat dibaca. Admin dapat mengunggah ulang dari panel.
                                    </p>
                                @else
                                    <p class="text-sm font-medium text-cream">Video belum tersedia</p>
                                    <p class="mt-1 text-xs text-cream/60">
                                        Status: {{ $lesson->video_status->getLabel() }}. Admin dapat mengunggah video dari panel.
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-6 flex flex-wrap items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-muted">
                            Lesson {{ str_pad($lessonNumber, 2, '0', STR_PAD_LEFT) }}
                        </p>
                        <h1 class="mt-2 text-balance text-2xl font-semibold tracking-[-0.02em] sm:text-3xl">{{ $lesson->title }}</h1>
                    </div>

                    @php
                        $statusClass = match ($lesson->video_status->value) {
                            'ready' => 'bg-moss/10 text-moss',
                            'failed' => 'bg-clay/10 text-clay-text',
                            'uploading' => 'bg-sand text-ink',
                            default => 'bg-sand text-muted',
                        };
                    @endphp
                    <span class="rounded-full px-2.5 py-1 text-[11px] font-medium {{ $statusClass }}">
                        {{ $lesson->video_status->getLabel() }}
                    </span>
                </div>

                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-muted">{{ $lesson->description }}</p>

                <p class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-xs text-muted">
                    @if ($lesson->formattedDuration())
                        <span>Durasi {{ $lesson->formattedDuration() }}</span>
                    @endif
                    @if ($lesson->formattedSize())
                        <span>Ukuran {{ $lesson->formattedSize() }}</span>
                    @endif
                    <span>Video privat</span>
                </p>

                <div class="mt-10 grid gap-3 border-t border-line pt-6 sm:grid-cols-2">
                    @if ($previousLesson)
                        <a href="{{ route('courses.lessons.show', [$course, $previousLesson]) }}" class="group rounded-xl border border-line bg-panel/50 p-4 transition hover:border-ink/30 hover:bg-panel/80">
                            <span class="flex items-center gap-1.5 text-[11px] uppercase tracking-[0.14em] text-muted">
                                <svg viewBox="0 0 16 16" class="h-3 w-3" fill="none" aria-hidden="true">
                                    <path d="M13 8H3M7 4 3 8l4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Sebelumnya
                            </span>
                            <span class="mt-1.5 block truncate text-sm font-medium transition group-hover:text-cobalt">{{ $previousLesson->title }}</span>
                        </a>
                    @else
                        <div class="rounded-xl border border-dashed border-line/70 p-4 text-xs text-muted">Ini lesson pertama.</div>
                    @endif

                    @if ($nextLesson)
                        <a href="{{ route('courses.lessons.show', [$course, $nextLesson]) }}" class="group rounded-xl border border-line bg-panel/50 p-4 text-right transition hover:border-ink/30 hover:bg-panel/80">
                            <span class="flex items-center justify-end gap-1.5 text-[11px] uppercase tracking-[0.14em] text-muted">
                                Berikutnya
                                <svg viewBox="0 0 16 16" class="h-3 w-3" fill="none" aria-hidden="true">
                                    <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="mt-1.5 block truncate text-sm font-medium transition group-hover:text-cobalt">{{ $nextLesson->title }}</span>
                        </a>
                    @else
                        <div class="rounded-xl border border-dashed border-line/70 p-4 text-right text-xs text-muted">Ini lesson terakhir.</div>
                    @endif
                </div>
            </div>

            <aside class="h-fit lg:sticky lg:top-24">
                <div class="overflow-hidden rounded-2xl border border-line bg-panel/60">
                    <div class="border-b border-line px-5 py-4">
                        <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-muted">Kurikulum</p>
                        <a href="{{ route('courses.show', $course) }}" class="mt-1 block text-sm font-semibold leading-snug transition hover:text-cobalt">
                            {{ $course->title }}
                        </a>
                    </div>

                    <ol class="max-h-[70vh] overflow-y-auto p-2">
                        @foreach ($course->lessons as $item)
                            @php($active = $item->id === $lesson->id)
                            <li>
                                <a
                                    href="{{ route('courses.lessons.show', [$course, $item]) }}"
                                    @if ($active) aria-current="page" @endif
                                    class="flex items-start gap-3 rounded-lg px-3 py-2.5 transition {{ $active ? 'bg-ink text-paper' : 'hover:bg-sand/60' }}"
                                >
                                    <span class="mt-0.5 font-serif text-sm italic {{ $active ? 'text-paper/70' : 'text-muted' }}">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-sm font-medium leading-snug">{{ $item->title }}</span>
                                        <span class="mt-1 block text-[11px] {{ $active ? 'text-paper/70' : 'text-muted' }}">
                                            {{ $item->formattedDuration() ?? ($item->isReady() ? 'Video' : 'Video menyusul') }}
                                        </span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </aside>
        </div>
    </div>
@endsection
