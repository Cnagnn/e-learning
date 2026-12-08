<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LessonVideoTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_stream_a_video(): void
    {
        [$course, $lesson] = $this->readyLesson();

        $this->get(route('lessons.video', $lesson))
            ->assertRedirect('/login');
    }

    public function test_student_can_stream_a_ready_video(): void
    {
        [$course, $lesson] = $this->readyLesson();

        $this->actingAs($this->student())
            ->get(route('lessons.video', $lesson))
            ->assertOk()
            ->assertHeader('Content-Type', 'video/mp4');
    }

    public function test_video_response_advertises_byte_ranges(): void
    {
        [$course, $lesson] = $this->readyLesson();

        $response = $this->actingAs($this->student())
            ->get(route('lessons.video', $lesson));

        $this->assertStringContainsString('bytes', (string) $response->headers->get('Accept-Ranges'));
    }

    public function test_student_cannot_stream_a_video_from_a_draft_course(): void
    {
        Storage::fake(Lesson::videoDisk());
        $course = Course::factory()->draft()->create();
        $lesson = Lesson::factory()->for($course)->withVideo()->create();

        $this->actingAs($this->student())
            ->get(route('lessons.video', $lesson))
            ->assertNotFound();
    }

    public function test_admin_can_stream_a_video_from_a_draft_course(): void
    {
        Storage::fake(Lesson::videoDisk());
        $course = Course::factory()->draft()->create();
        $lesson = Lesson::factory()->for($course)->withVideo()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('lessons.video', $lesson))
            ->assertOk();
    }

    public function test_lesson_without_a_video_cannot_be_streamed(): void
    {
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->create();

        $this->actingAs($this->student())
            ->get(route('lessons.video', $lesson))
            ->assertNotFound();
    }

    public function test_missing_file_cannot_be_streamed(): void
    {
        [$course, $lesson] = $this->readyLesson();

        Storage::disk(Lesson::videoDisk())->delete($lesson->video_path);

        $this->actingAs($this->student())
            ->get(route('lessons.video', $lesson))
            ->assertNotFound();
    }

    /**
     * @return array{0: Course, 1: Lesson}
     */
    private function readyLesson(): array
    {
        Storage::fake(Lesson::videoDisk());

        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->withVideo()->create();

        return [$course, $lesson];
    }

    private function student(): User
    {
        return User::factory()->student()->create();
    }
}
