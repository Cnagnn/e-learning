<?php

namespace Tests\Feature;

use Tests\TestCase;

class ThemeToggleTest extends TestCase
{
    public function test_home_page_renders_theme_switcher_with_three_modes(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('data-theme-switcher', false)
            ->assertSee('data-theme-option="system"', false)
            ->assertSee('data-theme-option="light"', false)
            ->assertSee('data-theme-option="dark"', false)
            ->assertSee('Tema tampilan: Sistem', false);
    }

    public function test_theme_is_applied_before_stylesheet_loads(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('lumina-theme', false)
            ->assertSee("classList.toggle('dark'", false)
            ->assertSee('prefers-color-scheme: dark', false);
    }

    public function test_login_page_also_renders_theme_switcher(): void
    {
        $response = $this->get('/login');

        $response->assertOk()
            ->assertSee('data-theme-toggle', false)
            ->assertSee('data-theme-option="dark"', false);
    }
}
