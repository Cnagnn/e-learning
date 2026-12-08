<?php

namespace Tests\Feature;

use App\Enums\CourseStatus;
use App\Filament\Resources\Courses\Pages\CreateCourse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_course_from_the_panel(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        Livewire::test(CreateCourse::class)
            ->fillForm([
                'title' => 'Course Baru dari Panel',
                'slug' => 'course-baru-dari-panel',
                'description' => 'Deskripsi course yang dibuat lewat panel admin.',
                'status' => CourseStatus::Published->value,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('courses', [
            'slug' => 'course-baru-dari-panel',
            'status' => CourseStatus::Published->value,
        ]);
    }

    public function test_student_cannot_open_course_management_pages(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get('/admin/courses')
            ->assertForbidden();
    }
}
