<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_login_page_is_available(): void
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_non_admin_users_cannot_access_the_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admins_can_access_the_panel(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_super_admins_can_access_the_panel(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)->get('/admin')->assertOk();
    }

    public function test_create_admin_command_creates_a_super_admin(): void
    {
        $this->artisan('zaffico:create-admin', [
            '--name' => 'ICT Admin',
            '--email' => 'ict@example.com',
            '--password' => 'a-very-long-password',
            '--super' => true,
        ])->assertSuccessful();

        $user = User::where('email', 'ict@example.com')->firstOrFail();

        $this->assertTrue($user->is_admin);
        $this->assertTrue($user->is_super_admin);
    }

    public function test_create_admin_command_rejects_short_passwords(): void
    {
        $this->artisan('zaffico:create-admin', [
            '--name' => 'Editor',
            '--email' => 'editor@example.com',
            '--password' => 'short',
        ])->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'editor@example.com']);
    }
}
