<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CourseCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalogue_only_lists_published_courses(): void
    {
        Course::factory()->published()->create(['title' => 'Course Tayang']);
        Course::factory()->draft()->create(['title' => 'Course Draft']);

        $this->actingAs($this->student())
            ->get('/courses')
            ->assertOk()
            ->assertSee('Course Tayang')
            ->assertDontSee('Course Draft');
    }

    public function test_search_filters_courses_by_title(): void
    {
        Course::factory()->published()->create(['title' => 'Dasar Pemrograman Web']);
        Course::factory()->published()->create(['title' => 'Desain Antarmuka']);

        $this->actingAs($this->student())
            ->get('/courses?q=web')
            ->assertOk()
            ->assertSee('Dasar Pemrograman Web')
            ->assertDontSee('Desain Antarmuka');
    }

    public function test_search_treats_like_wildcards_literally(): void
    {
        Course::factory()->published()->create(['title' => 'Diskon 100% untuk Member']);
        Course::factory()->published()->create(['title' => 'Nama_File dan Path']);
        Course::factory()->published()->create(['title' => 'Desain Antarmuka']);

        $this->actingAs($this->student())
            ->get(route('courses.index', ['q' => '%']))
            ->assertOk()
            ->assertSee('Diskon 100% untuk Member')
            ->assertDontSee('Desain Antarmuka');

        $this->actingAs($this->student())
            ->get(route('courses.index', ['q' => '_']))
            ->assertOk()
            ->assertSee('Nama_File dan Path')
            ->assertDontSee('Desain Antarmuka');
    }

    public function test_catalogue_formats_course_duration_past_an_hour(): void
    {
        $course = Course::factory()->published()->create(['title' => 'Kursus Panjang']);
        Lesson::factory()->for($course)->create(['duration_seconds' => 3661]);

        $this->actingAs($this->student())
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('1:01:01');
    }

    public function test_course_detail_formats_total_duration_past_an_hour(): void
    {
        $course = Course::factory()->published()->create(['title' => 'Kursus Panjang']);
        Lesson::factory()->for($course)->create(['duration_seconds' => 3661]);

        $this->actingAs($this->student())
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('1:01:01');
    }

    public function test_student_cannot_open_a_draft_course(): void
    {
        $course = Course::factory()->draft()->create();

        $this->actingAs($this->student())
            ->get(route('courses.show', $course))
            ->assertNotFound();
    }

    public function test_admin_can_preview_a_draft_course(): void
    {
        $course = Course::factory()->draft()->create(['title' => 'Materi Internal']);

        $this->actingAs($this->admin())
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Materi Internal');
    }

    public function test_course_detail_lists_lessons_in_curriculum_order(): void
    {
        $course = Course::factory()->published()->create();

        Lesson::factory()->for($course)->create(['title' => 'Lesson Ketiga', 'position' => 3]);
        Lesson::factory()->for($course)->create(['title' => 'Lesson Pertama', 'position' => 1]);
        Lesson::factory()->for($course)->create(['title' => 'Lesson Kedua', 'position' => 2]);

        $this->actingAs($this->student())
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSeeInOrder(['Lesson Pertama', 'Lesson Kedua', 'Lesson Ketiga']);
    }

    public function test_lesson_page_renders_for_a_published_course(): void
    {
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->create([
            'title' => 'Menyiapkan Lingkungan Kerja',
        ]);

        $this->actingAs($this->student())
            ->get(route('courses.lessons.show', [$course, $lesson]))
            ->assertOk()
            ->assertSee('Menyiapkan Lingkungan Kerja');
    }

    public function test_lesson_must_belong_to_the_course_in_the_url(): void
    {
        $course = Course::factory()->published()->create();
        $otherCourse = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($otherCourse)->create();

        $this->actingAs($this->student())
            ->get(route('courses.lessons.show', [$course, $lesson]))
            ->assertNotFound();
    }

    public function test_lesson_without_video_shows_a_placeholder(): void
    {
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->create();

        $this->actingAs($this->student())
            ->get(route('courses.lessons.show', [$course, $lesson]))
            ->assertOk()
            ->assertSee('Video belum tersedia');
    }

    public function test_ready_video_renders_a_retry_fallback(): void
    {
        Storage::fake(Lesson::videoDisk());
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->withVideo()->create();

        $this->actingAs($this->student())
            ->get(route('courses.lessons.show', [$course, $lesson]))
            ->assertOk()
            ->assertSee('data-video-player', false)
            ->assertSee('data-video-error', false)
            ->assertSee('Coba lagi');
    }

    private function student(): User
    {
        return User::factory()->student()->create();
    }

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }
}
