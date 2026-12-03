<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\EditProfile;
use App\Models\User;
use Database\Seeders\RolesAndUsersSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FilamentRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_accessible(): void
    {
        $this->assertSame(\Filament\Enums\ThemeMode::Dark, \Filament\Facades\Filament::getPanel('admin')->getDefaultThemeMode());
        $this->get('/admin/login')->assertOk();

        $httpsResponse = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'rioverde-cobach.redaysoft.com',
        ])->get('/admin/login');

        $httpsResponse->assertOk();
        $httpsResponse->assertSee('https://rioverde-cobach.redaysoft.com/css/filament/filament/app.css', false);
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

        $dashboard = $this->get('/admin');
        $dashboard->assertOk();
        $dashboard->assertSee('Seguridad');
        $dashboard->assertSee('Usuarios');
        $dashboard->assertSee('Roles');
        $dashboard->assertSee('Permisos');

        $this->get('/admin/users')->assertOk();
        $this->get('/admin/users/create')->assertOk();
        $this->get('/admin/shield/roles')->assertOk();
        $this->get('/admin/shield/roles/create')->assertOk();
        $this->get('/admin/permissions')->assertOk();
        $this->get('/admin/permissions/create')->assertOk();
    }

    public function test_administrador_cannot_access_seguridad_section(): void
    {
        $this->seed(RolesAndUsersSeeder::class);
        $admin = User::where('email', 'admin@cobach.local')->firstOrFail();

        $this->actingAs($admin);

        $dashboard = $this->get('/admin');
        $dashboard->assertOk();
        $dashboard->assertDontSee('Seguridad');

        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/users/create')->assertForbidden();
        $this->get('/admin/shield/roles')->assertForbidden();
        $this->get('/admin/shield/roles/create')->assertForbidden();
        $this->get('/admin/permissions')->assertForbidden();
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
        $this->assertTrue($adminRole->hasPermissionTo('ViewAny:Teacher'));
        $this->assertTrue($adminRole->hasPermissionTo('View:GeneralSchedulePage'));
        $this->assertFalse($adminRole->hasPermissionTo('ViewAny:User'));
        $this->assertFalse($adminRole->hasPermissionTo('ViewAny:Role'));
        $this->assertFalse($adminRole->hasPermissionTo('ViewAny:Permission'));
    }

    public function test_superuser_can_impersonate_user_and_return_to_original_session(): void
    {
        $this->seed(RolesAndUsersSeeder::class);

        $superuser = User::where('email', 'superuser@cobach.local')->firstOrFail();
        $admin = User::where('email', 'admin@cobach.local')->firstOrFail();

        $this->actingAs($superuser);

        // El listado de usuarios muestra la acción de suplantar
        $usersPage = $this->get('/admin/users');
        $usersPage->assertOk();
        $usersPage->assertSee('Iniciar sesión como');

        $impersonation = app(\App\Services\ImpersonationService::class);
        $this->assertFalse($impersonation->canImpersonate($superuser));
        $this->assertTrue($impersonation->canImpersonate($admin));

        // Iniciar suplantación como Administrador
        $impersonation->start($admin);
        $this->assertSame($admin->id, auth()->id());
        $this->assertTrue($impersonation->isImpersonating());

        // La sesión persiste en requests subsecuentes (AuthenticateSession) y muestra el banner
        $adminDashboard = $this->get('/admin');
        $adminDashboard->assertOk();
        $adminDashboard->assertSee('Estás navegando como');
        $adminDashboard->assertSee($admin->name);
        $adminDashboard->assertSee('Volver a mi cuenta');

        // Mientras suplanta al administrador, puede usar Horarios pero NO Seguridad
        $this->get('/admin/general-schedule-page')->assertOk();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/shield/roles')->assertForbidden();
        $this->get('/admin/permissions')->assertForbidden();

        // Volver a la cuenta original de Superuser
        $leaveResponse = $this->post('/admin/impersonation/leave');
        $leaveResponse->assertRedirect('/admin/users');

        $this->assertSame($superuser->id, auth()->id());
        $this->assertFalse($impersonation->isImpersonating());
        $this->get('/admin/users')->assertOk();
    }

    public function test_authenticated_users_can_view_profile_page_and_user_menu_link(): void
    {
        $this->seed(RolesAndUsersSeeder::class);

        $admin = User::where('email', 'admin@cobach.local')->firstOrFail();

        $this->actingAs($admin);

        $dashboard = $this->get('/admin');
        $dashboard->assertOk();
        $dashboard->assertSee('Mi Perfil y Contraseña');
        $dashboard->assertSee('/admin/profile');

        $profilePage = $this->get('/admin/profile');
        $profilePage->assertOk();
        $profilePage->assertSee('Mi Perfil y Seguridad');
        $profilePage->assertSee('Información Personal');
        $profilePage->assertSee('Cambio de Contraseña');
        $profilePage->assertSee($admin->name);
        $profilePage->assertSee($admin->email);
        $profilePage->assertSee('Administrador');
    }

    public function test_user_can_update_profile_and_change_password_with_current_password_validation(): void
    {
        $this->seed(RolesAndUsersSeeder::class);

        $admin = User::where('email', 'admin@cobach.local')->firstOrFail();

        $this->actingAs($admin);

        // Actualización de nombre sin cambiar contraseña ni correo
        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => 'Administrador Actualizado',
                'email' => $admin->email,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $admin->refresh();
        $this->assertSame('Administrador Actualizado', $admin->name);

        // Intentar cambiar contraseña con contraseña actual incorrecta debe fallar
        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => $admin->name,
                'email' => $admin->email,
                'password' => 'NuevaClave123!',
                'passwordConfirmation' => 'NuevaClave123!',
                'currentPassword' => 'clave-incorrecta',
            ])
            ->call('save')
            ->assertHasFormErrors(['currentPassword']);

        // Cambiar contraseña con la contraseña actual correcta debe funcionar
        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => $admin->name,
                'email' => $admin->email,
                'password' => 'NuevaClave123!',
                'passwordConfirmation' => 'NuevaClave123!',
                'currentPassword' => 'password',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $admin->refresh();
        $this->assertTrue(Hash::check('NuevaClave123!', $admin->password));
        $this->assertSame($admin->id, auth()->id());
    }

    public function test_profile_validates_unique_email_and_rejects_existing_email_case_insensitively(): void
    {
        $this->seed(RolesAndUsersSeeder::class);

        $admin = User::where('email', 'admin@cobach.local')->firstOrFail();

        $this->actingAs($admin);

        // Validación en vivo al escribir un correo ya registrado (incluso con mayúsculas) muestra mensaje claro en español
        Livewire::test(EditProfile::class)
            ->set('data.email', 'SUPERUSER@cobach.local')
            ->assertHasErrors(['data.email'])
            ->assertSee('Este correo electrónico ya está en uso por otro usuario.');

        // Al intentar guardar con un correo ya existente, debe rechazarlo con notificación y error legible
        Livewire::test(EditProfile::class)
            ->set('data.email', 'superuser@cobach.local')
            ->fillForm([
                'name' => $admin->name,
                'email' => 'superuser@cobach.local',
                'currentPassword' => 'password',
            ])
            ->call('save')
            ->assertHasFormErrors(['email'])
            ->assertSee('Este correo electrónico ya está en uso por otro usuario.')
            ->assertNotified('Correo electrónico no disponible');

        $admin->refresh();
        $this->assertSame('admin@cobach.local', $admin->email);

        // Cambiar a un correo nuevo disponible sí funciona, recorta espacios y normaliza a minúsculas
        Livewire::test(EditProfile::class)
            ->set('data.email', '  Nuevo.Admin@Cobach.Local  ')
            ->fillForm([
                'name' => $admin->name,
                'email' => '  Nuevo.Admin@Cobach.Local  ',
                'currentPassword' => 'password',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $admin->refresh();
        $this->assertSame('nuevo.admin@cobach.local', $admin->email);
    }
}
