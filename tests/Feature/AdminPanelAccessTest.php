<?php

namespace Tests\Feature;

use App\Filament\Auth\Login;
use App\Filament\Auth\RequestPasswordReset;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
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
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Welcome back')
            ->assertSee('Back to public website')
            ->assertSee(config('zaffico.name'), false);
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

    public function test_admin_login_is_rate_limited_after_three_attempts(): void
    {
        User::factory()->admin()->create(['email' => 'locked@example.com']);

        $component = Login::class;
        $key = 'livewire-rate-limiter:'.sha1($component.'|authenticate|'.'127.0.0.1');

        RateLimiter::clear($key);

        for ($i = 0; $i < 3; $i++) {
            Livewire::test($component)
                ->set('data.email', 'locked@example.com')
                ->set('data.password', 'wrong-password')
                ->call('authenticate');
        }

        Livewire::test($component)
            ->set('data.email', 'locked@example.com')
            ->set('data.password', 'wrong-password')
            ->call('authenticate')
            ->assertNotified();

        $this->assertTrue(RateLimiter::tooManyAttempts($key, 3));
    }

    public function test_admin_password_reset_request_is_rate_limited_after_three_attempts(): void
    {
        $component = RequestPasswordReset::class;
        $key = 'livewire-rate-limiter:'.sha1($component.'|request|'.'127.0.0.1');

        RateLimiter::clear($key);

        for ($i = 0; $i < 3; $i++) {
            Livewire::test($component)
                ->set('data.email', 'unknown@example.com')
                ->call('request');
        }

        Livewire::test($component)
            ->set('data.email', 'unknown@example.com')
            ->call('request')
            ->assertNotified();

        $this->assertTrue(RateLimiter::tooManyAttempts($key, 3));
    }

    public function test_admin_user_seeder_creates_zaffico_accounts(): void
    {
        $this->seed(AdminUserSeeder::class);

        $superAdmin = User::where('email', 'superadmin@zaffico.co.zm')->firstOrFail();
        $this->assertTrue($superAdmin->is_admin);
        $this->assertTrue($superAdmin->is_super_admin);
        $this->assertTrue(Hash::check('password', $superAdmin->password));

        $admin = User::where('email', 'admin@zaffico.co.zm')->firstOrFail();
        $this->assertTrue($admin->is_admin);
        $this->assertFalse($admin->is_super_admin);
        $this->assertTrue(Hash::check('password', $admin->password));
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
