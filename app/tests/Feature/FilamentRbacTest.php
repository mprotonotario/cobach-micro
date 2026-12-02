<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndUsersSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FilamentRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_accessible(): void
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_seeder_creates_superuser_and_administrador_roles_and_users(): void
    {
        $this->seed(RolesAndUsersSeeder::class);

        $this->assertDatabaseHas('roles', ['name' => 'superuser']);
        $this->assertDatabaseHas('roles', ['name' => 'administrador']);

        $superuser = User::where('email', 'superuser@cobach.local')->first();
        $admin = User::where('email', 'admin@cobach.local')->first();

        $this->assertNotNull($superuser);
        $this->assertNotNull($admin);
        $this->assertTrue($superuser->hasRole('superuser'));
        $this->assertTrue($admin->hasRole('administrador'));
    }

    public function test_superuser_can_access_users_roles_and_permissions_crud(): void
    {
        $this->seed(RolesAndUsersSeeder::class);
        $superuser = User::where('email', 'superuser@cobach.local')->firstOrFail();

        $this->actingAs($superuser);

        $this->get('/admin')->assertOk();
        $this->get('/admin/users')->assertOk();
        $this->get('/admin/users/create')->assertOk();
        $this->get('/admin/shield/roles')->assertOk();
        $this->get('/admin/shield/roles/create')->assertOk();
        $this->get('/admin/permissions')->assertOk();
        $this->get('/admin/permissions/create')->assertOk();
    }

    public function test_administrador_can_manage_users_and_view_roles_and_permissions(): void
    {
        $this->seed(RolesAndUsersSeeder::class);
        $admin = User::where('email', 'admin@cobach.local')->firstOrFail();

        $this->actingAs($admin);

        $this->get('/admin')->assertOk();
        $this->get('/admin/users')->assertOk();
        $this->get('/admin/users/create')->assertOk();
        $this->get('/admin/shield/roles')->assertOk();
        $this->get('/admin/permissions')->assertOk();

        $this->get('/admin/shield/roles/create')->assertForbidden();
        $this->get('/admin/permissions/create')->assertForbidden();
    }

    public function test_user_without_roles_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_seeded_roles_have_expected_permissions(): void
    {
        $this->seed(RolesAndUsersSeeder::class);

        $superuserRole = Role::findByName('superuser', 'web');
        $adminRole = Role::findByName('administrador', 'web');

        $this->assertGreaterThan(0, $superuserRole->permissions()->count());
        $this->assertTrue($adminRole->hasPermissionTo('ViewAny:User'));
        $this->assertTrue($adminRole->hasPermissionTo('Create:User'));
        $this->assertTrue($adminRole->hasPermissionTo('ViewAny:Role'));
        $this->assertFalse($adminRole->hasPermissionTo('Delete:Role'));
    }
}
