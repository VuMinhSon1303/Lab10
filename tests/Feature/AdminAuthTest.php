<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_and_open_the_dashboard(): void
    {
        $admin = $this->createAdmin();

        $response = $this->post('/admin-dashboard', [
            'admin_email' => $admin->admin_email,
            'admin_password' => 'correct-password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAdmin($admin);
        $this->get('/dashboard')
            ->assertOk()
            ->assertSeeText($admin->admin_name);
    }

    public function test_invalid_credentials_do_not_create_an_admin_session(): void
    {
        $admin = $this->createAdmin();

        $this->from('/admin')
            ->post('/admin-dashboard', [
                'admin_email' => $admin->admin_email,
                'admin_password' => 'wrong-password',
            ])
            ->assertRedirect('/admin')
            ->assertSessionHasErrors('admin_email');

        $this->assertGuestAdmin();
    }

    public function test_dashboard_redirects_guests_to_the_login_page(): void
    {
        $this->get('/dashboard')->assertRedirect('/admin');
    }

    public function test_storefront_pages_render_with_local_assets(): void
    {
        foreach (['/', '/trang-chu', '/product', '/news', '/contact'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('frontend/css/main.css')
                ->assertSee('frontend/images/home/logo.png');
        }
    }

    public function test_admin_can_log_out_and_cannot_reopen_the_dashboard(): void
    {
        $admin = $this->createAdmin();

        $this->withSession([
            'admin_id' => $admin->admin_id,
            'admin_name' => $admin->admin_name,
        ])->post('/logout')->assertRedirect('/admin');

        $this->get('/dashboard')->assertRedirect('/admin');
    }

    private function createAdmin(): Admin
    {
        return Admin::create([
            'admin_email' => 'admin@example.test',
            'admin_password' => Hash::make('correct-password'),
            'admin_name' => 'Test Admin',
            'admin_phone' => '0123456789',
        ]);
    }

    private function assertAuthenticatedAdmin(Admin $admin): void
    {
        $this->assertSame($admin->admin_id, session('admin_id'));
    }

    private function assertGuestAdmin(): void
    {
        $this->assertNull(session('admin_id'));
    }
}
