<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProvisionAdminsCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_provisions_active_admins_securely(): void
    {
        $this->artisan('aocc:provision-admins', [
            '--username' => ['admin1', 'admin2'],
            '--name' => ['Admin Satu', 'Admin Dua'],
            '--password' => 'SuperSecretAdminPass123!',
        ])->assertSuccessful();

        $admin1 = User::query()->where('username', 'admin1')->firstOrFail();
        $admin2 = User::query()->where('username', 'admin2')->firstOrFail();

        $this->assertTrue($admin1->is_active);
        $this->assertTrue($admin2->is_active);
        $this->assertTrue(Hash::check('SuperSecretAdminPass123!', $admin1->password));
        $this->assertTrue(Hash::check('SuperSecretAdminPass123!', $admin2->password));
    }

    public function test_it_rejects_short_passwords(): void
    {
        $this->artisan('aocc:provision-admins', [
            '--username' => ['admin1'],
            '--password' => 'short',
        ])->assertFailed();

        $this->assertDatabaseCount('users', 0);
    }
}
