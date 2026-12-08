<?php

namespace Tests\Feature;

use App\Enums\LessonStatus;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LessonModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_lessons_get_sequential_positions(): void
    {
        $course = Course::factory()->published()->create();

        $first = Lesson::factory()->for($course)->create();
        $second = Lesson::factory()->for($course)->create();
        $third = Lesson::factory()->for($course)->create();

        $this->assertSame(1, $first->position);
        $this->assertSame(2, $second->position);
        $this->assertSame(3, $third->position);
    }

    public function test_explicit_position_is_kept(): void
    {
        $course = Course::factory()->published()->create();

        $lesson = Lesson::factory()->for($course)->create(['position' => 7]);

        $this->assertSame(7, $lesson->position);
    }

    public function test_uploaded_video_is_marked_ready_with_metadata(): void
    {
        Storage::fake(Lesson::videoDisk());
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->create();

        $path = 'lessons/videos/ready.mp4';
        Storage::disk(Lesson::videoDisk())->put(
            $path,
            file_get_contents(database_path('seeders/samples/web.mp4')),
        );

        $lesson->update(['video_path' => $path, 'video_original_name' => 'ready.mp4']);
        $lesson->refresh();

        $this->assertSame(LessonStatus::Ready, $lesson->video_status);
        $this->assertSame('video/mp4', $lesson->video_mime);
        $this->assertGreaterThan(0, $lesson->video_size);
        $this->assertNotNull($lesson->duration_seconds);
    }

    public function test_non_video_file_is_marked_failed(): void
    {
        Storage::fake(Lesson::videoDisk());
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->create();

        $path = 'lessons/videos/not-a-video.mp4';
        Storage::disk(Lesson::videoDisk())->put($path, 'ini bukan video');

        $lesson->update(['video_path' => $path]);
        $lesson->refresh();

        $this->assertSame(LessonStatus::Failed, $lesson->video_status);
        $this->assertFalse($lesson->isReady());
    }

    public function test_missing_file_is_marked_failed(): void
    {
        Storage::fake(Lesson::videoDisk());
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->create();

        $lesson->update(['video_path' => 'lessons/videos/hilang.mp4']);
        $lesson->refresh();

        $this->assertSame(LessonStatus::Failed, $lesson->video_status);
    }

    public function test_removing_the_video_resets_the_status_to_pending(): void
    {
        Storage::fake(Lesson::videoDisk());
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->withVideo()->create();

        $lesson->update(['video_path' => null]);
        $lesson->refresh();

        $this->assertSame(LessonStatus::Pending, $lesson->video_status);
        $this->assertNull($lesson->video_size);
    }

    public function test_updating_other_fields_does_not_rescan_the_video(): void
    {
        Storage::fake(Lesson::videoDisk());
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->withVideo()->create();

        Storage::disk(Lesson::videoDisk())->delete($lesson->video_path);

        $lesson->update(['title' => 'Judul yang diperbarui']);
        $lesson->refresh();

        $this->assertSame(LessonStatus::Ready, $lesson->video_status);
        $this->assertSame('Judul yang diperbarui', $lesson->title);
    }

    public function test_replacing_a_video_deletes_the_old_file(): void
    {
        Storage::fake(Lesson::videoDisk());
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->withVideo()->create();

        $oldPath = $lesson->video_path;
        $newPath = 'lessons/videos/replacement.mp4';
        Storage::disk(Lesson::videoDisk())->put(
            $newPath,
            file_get_contents(database_path('seeders/samples/design.mp4')),
        );

        $lesson->update(['video_path' => $newPath]);

        Storage::disk(Lesson::videoDisk())->assertMissing($oldPath);
        Storage::disk(Lesson::videoDisk())->assertExists($newPath);
    }

    public function test_deleting_a_lesson_deletes_its_file(): void
    {
        Storage::fake(Lesson::videoDisk());
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->withVideo()->create();
        $path = $lesson->video_path;

        $lesson->delete();

        Storage::disk(Lesson::videoDisk())->assertMissing($path);
        $this->assertDatabaseMissing('lessons', ['id' => $lesson->id]);
    }

    public function test_deleting_a_course_deletes_lessons_and_files(): void
    {
        Storage::fake(Lesson::videoDisk());
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->withVideo()->create();
        $path = $lesson->video_path;

        $course->delete();

        Storage::disk(Lesson::videoDisk())->assertMissing($path);
        $this->assertDatabaseMissing('lessons', ['id' => $lesson->id]);
    }
}
