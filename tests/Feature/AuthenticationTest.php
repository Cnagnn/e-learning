<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Lanjutkan belajar.');
    }

    public function test_student_is_redirected_to_catalogue_after_login(): void
    {
        $student = User::factory()->student()->create([
            'email' => 'student@example.test',
        ]);

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'password',
        ])->assertRedirect(route('courses.index'));

        $this->assertAuthenticatedAs($student);
    }

    public function test_admin_is_redirected_to_panel_after_login(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.test',
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->from('/login')
            ->post('/login', [
                'email' => $user->email,
                'password' => 'password-salah',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_errors_are_linked_to_the_form_fields(): void
    {
        $user = User::factory()->create();

        $this->followingRedirects()
            ->from('/login')
            ->post('/login', [
                'email' => $user->email,
                'password' => 'password-salah',
            ])
            ->assertOk()
            ->assertSee('id="login-error"', false)
            ->assertSee('aria-describedby="login-error"', false);
    }

    public function test_guest_is_redirected_from_catalogue_to_login(): void
    {
        $this->get('/courses')->assertRedirect('/login');
    }

    public function test_student_cannot_access_admin_panel(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_access_admin_panel(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();
    }

    public function test_user_can_logout(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->post('/logout')
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
