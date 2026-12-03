<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Artisan::call('shield:generate', [
            '--all' => true,
            '--panel' => 'admin',
            '--option' => 'permissions',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $superuserRole = Role::firstOrCreate([
            'name' => 'superuser',
            'guard_name' => 'web',
        ]);

        $adminRole = Role::firstOrCreate([
            'name' => 'administrador',
            'guard_name' => 'web',
        ]);

        $allPermissions = Permission::all();
        $superuserRole->syncPermissions($allPermissions);

        $adminPermissions = Permission::query()
            ->where(function ($query): void {
                $query->where('name', 'like', '%:Teacher')
                    ->orWhere('name', 'like', '%:Subject')
                    ->orWhere('name', 'like', '%:Group')
                    ->orWhere('name', 'like', '%:Period')
                    ->orWhere('name', 'like', '%:PeriodSubjectAssignment')
                    ->orWhere('name', 'View:GeneralSchedulePage');
            })
            ->get();

        $adminRole->syncPermissions($adminPermissions);

        $superuser = User::firstOrCreate(
            ['email' => 'superuser@cobach.local'],
            [
                'name' => 'Super User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $superuser->syncRoles([$superuserRole]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@cobach.local'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles([$adminRole]);
    }
}
