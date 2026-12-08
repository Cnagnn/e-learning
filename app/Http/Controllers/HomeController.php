<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user !== null) {
            return redirect()->to($user->isAdmin() ? '/admin' : route('courses.index'));
        }

        $courses = Course::query()
            ->published()
            ->withCount('lessons')
            ->orderBy('id')
            ->limit(3)
            ->get();

        return view('home', [
            'courses' => $courses,
            'courseCount' => Course::query()->published()->count(),
            'lessonCount' => Lesson::query()
                ->whereHas('course', fn ($query) => $query->published())
                ->count(),
        ]);
    }
}
