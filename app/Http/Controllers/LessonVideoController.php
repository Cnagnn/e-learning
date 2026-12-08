<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LessonVideoController extends Controller
{
    /**
     * Stream a private lesson video after checking the viewer's role and the
     * course publication state. BinaryFileResponse supports HTTP range
     * requests, so the player can seek without downloading the whole file.
     */
    public function __invoke(Request $request, Lesson $lesson): BinaryFileResponse
    {
        $user = $request->user();

        $lesson->loadMissing('course');

        if (! $user->isAdmin()) {
            abort_unless(
                $user->isStudent() && $lesson->course->isPublished(),
                404,
            );
        }

        abort_unless($lesson->isReady() && filled($lesson->video_path), 404);

        $disk = Storage::disk(Lesson::videoDisk());

        abort_unless($disk->exists($lesson->video_path), 404);

        return response()->file($disk->path($lesson->video_path), [
            'Content-Type' => $lesson->video_mime ?: 'video/mp4',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }
}
