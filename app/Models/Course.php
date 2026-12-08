<?php

namespace App\Models;

use App\Enums\CourseStatus;
use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'slug', 'description', 'status'])]
class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => CourseStatus::class,
        ];
    }

    protected static function booted(): void
    {
        // Delete lessons one by one so their private video files are removed
        // as well; the database cascade alone would orphan those files.
        static::deleting(function (Course $course): void {
            $course->lessons()->get()->each->delete();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return HasMany<Lesson, $this>
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('position');
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', CourseStatus::Published);
    }

    public function isPublished(): bool
    {
        return $this->status === CourseStatus::Published;
    }

    /**
     * Total runtime of all lessons, in seconds.
     */
    public function totalDuration(): int
    {
        return (int) $this->lessons->sum('duration_seconds');
    }

    /**
     * Deterministic accent used by the student UI. Keeps covers distinct
     * without shipping image assets for a demo catalogue.
     */
    public function accent(): string
    {
        return ['cobalt', 'clay', 'moss'][$this->id % 3] ?? 'cobalt';
    }
}
