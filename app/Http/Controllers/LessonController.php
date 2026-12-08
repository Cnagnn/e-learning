<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function show(Request $request, Course $course, Lesson $lesson): View
    {
        abort_unless(
            $course->isPublished() || $request->user()->isAdmin(),
            404,
        );

        abort_unless($lesson->course_id === $course->id, 404);

        $course->load('lessons');

        $lessons = $course->lessons;
        $index = $lessons->search(fn (Lesson $item): bool => $item->id === $lesson->id);

        return view('courses.lessons.show', [
            'course' => $course,
            'lesson' => $lesson,
            'lessonNumber' => $index === false ? 0 : $index + 1,
            'previousLesson' => $index !== false && $index > 0 ? $lessons[$index - 1] : null,
            'nextLesson' => $index !== false ? $lessons->get($index + 1) : null,
        ]);
    }
}
