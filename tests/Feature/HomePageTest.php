<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_summarises_the_whole_published_catalogue(): void
    {
        $courses = Course::factory()->published()->count(4)->create();

        foreach ($courses as $course) {
            Lesson::factory()->for($course)->count(2)->create();
        }

        $draft = Course::factory()->draft()->create();
        Lesson::factory()->for($draft)->count(3)->create();

        $response = $this->get('/');

        $response->assertOk();
        $this->assertSame(4, $response->viewData('courseCount'));
        $this->assertSame(8, $response->viewData('lessonCount'));
    }
}
