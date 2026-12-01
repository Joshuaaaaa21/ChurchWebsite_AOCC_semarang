<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_active_admin_can_login_and_logout(): void
    {
        $admin = User::factory()->create([
            'username' => 'adminaocc',
            'password' => Hash::make('StrongPassword123!'),
            'is_active' => true,
        ]);

        $response = $this->post(route('admin.authenticate'), [
            'username' => 'adminaocc',
            'password' => 'StrongPassword123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertNotNull($admin->fresh()?->last_login_at);

        $this->get(route('admin.dashboard'))->assertOk();

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_inactive_admin_cannot_login_or_access_dashboard(): void
    {
        $inactive = User::factory()->inactive()->create([
            'username' => 'nonaktif',
            'password' => Hash::make('StrongPassword123!'),
        ]);

        $response = $this->post(route('admin.authenticate'), [
            'username' => 'nonaktif',
            'password' => 'StrongPassword123!',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();

        // Even if authenticated then deactivated mid-session, middleware logs out
        $inactive->update(['is_active' => true]);
        $this->actingAs($inactive);
        $inactive->update(['is_active' => false]);

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }
}
