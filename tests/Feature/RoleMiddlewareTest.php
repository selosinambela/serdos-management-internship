<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_admin_route(): void
    {
        $role = Role::create(['nama_role' => 'Admin']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/admin');

        $response->assertOk();
    }

    public function test_verifikator_can_access_verifikator_route(): void
    {
        $role = Role::create(['nama_role' => 'Verifikator']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/verifikator');

        $response->assertOk();
    }

    public function test_verifikator_cannot_access_admin_route(): void
    {
        $role = Role::create(['nama_role' => 'Verifikator']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/admin');

        $response->assertForbidden();
    }
}
