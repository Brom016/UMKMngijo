<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengelola_cannot_manage_accounts(): void
    {
        $pengelola = User::factory()->create(['role' => 'pengelola']);

        $this->actingAs($pengelola)->get(route('admin.pengelola.index'))->assertForbidden();
        $this->actingAs($pengelola)->get(route('admin.settings.edit'))->assertForbidden();
    }

    public function test_pengelola_can_access_dashboard_and_umkm(): void
    {
        $pengelola = User::factory()->create(['role' => 'pengelola']);

        $this->actingAs($pengelola)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($pengelola)->get(route('admin.umkm.index'))->assertOk();
    }

    public function test_admin_can_manage_accounts_and_settings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.pengelola.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.settings.edit'))->assertOk();
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $other = User::factory()->create(['role' => 'pengelola']);

        $this->actingAs($admin)->delete(route('admin.pengelola.destroy', $other))->assertRedirect();

        $this->actingAs($admin)->delete(route('admin.pengelola.destroy', $admin));
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
