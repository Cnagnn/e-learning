<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);

        $courses = Course::query()
            ->published()
            ->withCount('lessons')
            ->withSum('lessons', 'duration_seconds')
            ->when($search !== '', function ($query) use ($escapedSearch): void {
                $query->where(function ($query) use ($escapedSearch): void {
                    $query->where('title', 'like', '%'.$escapedSearch.'%')
                        ->orWhere('description', 'like', '%'.$escapedSearch.'%');
                });
            })
            ->orderBy('title')
            ->get();

        return view('courses.index', [
            'courses' => $courses,
            'search' => $search,
        ]);
    }

    public function show(Request $request, Course $course): View
    {
        abort_unless(
            $course->isPublished() || $request->user()->isAdmin(),
            404,
        );

        $course->load('lessons');

        return view('courses.show', [
            'course' => $course,
            'firstLesson' => $course->lessons->first(),
        ]);
    }
}
