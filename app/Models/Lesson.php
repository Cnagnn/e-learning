<?php

namespace App\Models;

use App\Enums\LessonStatus;
use Database\Factories\LessonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'course_id',
    'title',
    'description',
    'video_path',
    'video_original_name',
    'video_mime',
    'video_size',
    'duration_seconds',
    'video_status',
    'position',
])]
class Lesson extends Model
{
    /** @use HasFactory<LessonFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'video_status' => LessonStatus::class,
            'video_size' => 'integer',
            'duration_seconds' => 'integer',
            'position' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('position');
    }

    public function isReady(): bool
    {
        return $this->video_status === LessonStatus::Ready;
    }

    public function streamUrl(): string
    {
        return route('lessons.video', $this);
    }

    public function formattedDuration(): ?string
    {
        return self::formatDuration($this->duration_seconds);
    }

    /**
     * Format seconds as MM:SS, or H:MM:SS when the duration passes an hour.
     */
    public static function formatDuration(?int $seconds): ?string
    {
        if ($seconds === null) {
            return null;
        }

        $seconds = max(0, $seconds);
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $remaining = $seconds % 60;

        return $hours > 0
            ? sprintf('%d:%02d:%02d', $hours, $minutes, $remaining)
            : sprintf('%02d:%02d', $minutes, $remaining);
    }

    public function formattedSize(): ?string
    {
        if ($this->video_size === null) {
            return null;
        }

        return $this->video_size >= 1024 * 1024
            ? number_format($this->video_size / 1024 / 1024, 1).' MB'
            : number_format($this->video_size / 1024, 0).' KB';
    }

    public static function videoDisk(): string
    {
        return config('elearning.video_disk', 'local');
    }

    protected static function booted(): void
    {
        static::saving(function (Lesson $lesson): void {
            if (! $lesson->exists && (int) $lesson->position === 0) {
                $lesson->position = (int) static::query()
                    ->where('course_id', $lesson->course_id)
                    ->max('position') + 1;
            }

            if (! $lesson->isDirty('video_path')) {
                return;
            }

            // A new path is stored before it is verified; the saved hook
            // promotes it to "ready" or "failed" straight after.
            $lesson->video_status = blank($lesson->video_path)
                ? LessonStatus::Pending
                : LessonStatus::Uploading;
            $lesson->video_size = null;
            $lesson->video_mime = null;
            $lesson->duration_seconds = null;

            if (blank($lesson->video_path)) {
                $lesson->video_original_name = null;
            }
        });

        static::saved(function (Lesson $lesson): void {
            if ($lesson->wasChanged('video_path')) {
                $lesson->syncVideoMetadata();
            }
        });

        static::updated(function (Lesson $lesson): void {
            $previous = $lesson->getOriginal('video_path');

            if (filled($previous) && $previous !== $lesson->video_path) {
                Storage::disk(self::videoDisk())->delete($previous);
            }
        });

        static::deleted(function (Lesson $lesson): void {
            if (filled($lesson->video_path)) {
                Storage::disk(self::videoDisk())->delete($lesson->video_path);
            }
        });
    }

    /**
     * Verify the stored file and refresh its derived metadata whenever the
     * video path changes.
     */
    public function syncVideoMetadata(): void
    {
        if (blank($this->video_path)) {
            $this->forceFill([
                'video_status' => LessonStatus::Pending,
                'video_size' => null,
                'video_mime' => null,
                'duration_seconds' => null,
            ])->saveQuietly();

            return;
        }

        $disk = Storage::disk(self::videoDisk());

        if (! $disk->exists($this->video_path)) {
            $this->forceFill(['video_status' => LessonStatus::Failed])->saveQuietly();

            return;
        }

        $path = $this->video_path;
        $absolutePath = $disk->path($path);
        $mime = $this->detectMimeType($absolutePath);
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        $isVideo = str_starts_with($mime, 'video/')
            || ($mime === 'application/octet-stream'
                && in_array($extension, ['mp4', 'm4v', 'webm', 'ogg', 'ogv', 'mov'], true));

        $this->forceFill([
            'video_status' => $isVideo ? LessonStatus::Ready : LessonStatus::Failed,
            'video_mime' => $mime,
            'video_size' => $disk->size($path),
            'duration_seconds' => $this->detectDuration($absolutePath),
        ])->saveQuietly();
    }

    /**
     * Inspect the file contents rather than trusting the extension, so a
     * renamed non-video file is reported as failed.
     */
    protected function detectMimeType(string $absolutePath): string
    {
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);

            if ($finfo !== false) {
                $mime = finfo_file($finfo, $absolutePath);

                // finfo_close() is deprecated since PHP 8.5; the handle is
                // released automatically when it goes out of scope.
                if (is_string($mime) && $mime !== '') {
                    return $mime;
                }
            }
        }

        return Storage::disk(self::videoDisk())->mimeType($this->video_path)
            ?: 'application/octet-stream';
    }

    protected function detectDuration(string $absolutePath): ?int
    {
        if (! function_exists('shell_exec')) {
            return null;
        }

        $ffprobe = trim((string) @shell_exec('command -v ffprobe 2>/dev/null'));

        if ($ffprobe === '') {
            return null;
        }

        $output = @shell_exec(sprintf(
            '%s -v error -show_entries format=duration -of default=nw=1:nk=1 %s 2>/dev/null',
            escapeshellcmd($ffprobe),
            escapeshellarg($absolutePath),
        ));

        $duration = trim((string) $output);

        if (! is_numeric($duration) || (float) $duration <= 0) {
            return null;
        }

        return (int) round((float) $duration);
    }
}
