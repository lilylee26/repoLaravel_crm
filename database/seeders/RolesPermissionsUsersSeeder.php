<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesPermissionsUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Permisos (puedes crecer la lista luego)
        $manageUsers = Permission::firstOrCreate(['name' => 'manage users', 'guard_name' => 'web']);

        // Roles
        $admin    = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $gerente  = Role::firstOrCreate(['name' => 'gerente', 'guard_name' => 'web']);
        $empleado = Role::firstOrCreate(['name' => 'empleado', 'guard_name' => 'web']);

        // Asignación de permisos a roles
        $admin->givePermissionTo([$manageUsers]);
        // gerente y empleado sin permisos especiales por ahora

        // Usuario admin
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            ['name' => 'Admin', 'password' => Hash::make('admin')]
        );
        $adminUser->syncRoles(['admin']);

        // Usuario gerente demo
        $gerenteUser = User::firstOrCreate(
            ['email' => 'gerente@demo.com'],
            ['name' => 'Gerente', 'password' => Hash::make('gerente')]
        );
        $gerenteUser->syncRoles(['gerente']);

        // Usuario empleado demo
        $empleadoUser = User::firstOrCreate(
            ['email' => 'empleado@demo.com'],
            ['name' => 'Empleado', 'password' => Hash::make('empleado')]
        );
        $empleadoUser->syncRoles(['empleado']);
    }
}
