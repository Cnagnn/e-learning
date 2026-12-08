<?php

namespace App\Filament\Widgets;

use App\Enums\CourseStatus;
use App\Enums\LessonStatus;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CourseStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $courses = Course::count();
        $published = Course::where('status', CourseStatus::Published)->count();
        $lessons = Lesson::count();
        $ready = Lesson::where('video_status', LessonStatus::Ready)->count();
        $students = User::where('role', 'student')->count();
        $bytes = (int) Lesson::sum('video_size');

        return [
            Stat::make('Course', (string) $courses)
                ->description($published.' published')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('primary'),
            Stat::make('Lesson', (string) $lessons)
                ->description($ready.' video siap diputar')
                ->descriptionIcon('heroicon-m-play-circle')
                ->color('success'),
            Stat::make('Student', (string) $students)
                ->description('Akun student terdaftar')
                ->descriptionIcon('heroicon-m-academic-cap'),
            Stat::make('Penyimpanan video', $this->formatBytes($bytes))
                ->description('Total file di disk privat')
                ->descriptionIcon('heroicon-m-server-stack'),
        ];
    }

    protected function formatBytes(int $bytes): string
    {
        if ($bytes >= 1024 * 1024 * 1024) {
            return number_format($bytes / 1024 / 1024 / 1024, 1).' GB';
        }

        if ($bytes >= 1024 * 1024) {
            return number_format($bytes / 1024 / 1024, 1).' MB';
        }

        return number_format($bytes / 1024, 0).' KB';
    }
}
