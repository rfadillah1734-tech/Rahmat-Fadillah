<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'admin.name' => 'Admin Uji',
            'admin.email' => 'admin@up.ac.id',
            'admin.password' => 'kata-sandi-rahasia',
        ]);
    }

    private function loginAsAdmin(): void
    {
        $this->post('/login', [
            'email' => 'admin@up.ac.id',
            'password' => 'kata-sandi-rahasia',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_pages_can_be_opened(): void
    {
        $this->loginAsAdmin();

        $routes = [
            route('admin.dashboard'),
            route('admin.materials.index'),
            route('admin.news.index'),
            route('admin.announcements.index'),
            route('admin.study-programs.index'),
            route('admin.facilities.index'),
            route('admin.settings.edit'),
        ];

        foreach ($routes as $route) {
            $this->get($route)->assertOk();
        }
    }
}