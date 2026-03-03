<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            'view apps',
            'create apps',
            'update apps',
            'delete apps',
            'toggle apps',
            'reveal app secrets',
            'rotate app secrets',
            'view clusters',
            'create clusters',
            'update clusters',
            'delete clusters',
            'view nodes',
            'create nodes',
            'update nodes',
            'delete nodes',
            'toggle node traffic',
            'view webhooks',
            'create webhooks',
            'update webhooks',
            'delete webhooks',
            'view policies',
            'update policies',
            'view audit logs',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Viewer role
        $viewerRole = Role::firstOrCreate(['name' => 'Viewer']);
        $viewerRole->givePermissionTo([
            'view apps',
            'view clusters',
            'view nodes',
            'view webhooks',
            'view policies',
            'view audit logs',
        ]);

        // Operator role
        $operatorRole = Role::firstOrCreate(['name' => 'Operator']);
        $operatorRole->givePermissionTo($viewerRole->permissions);
        $operatorRole->givePermissionTo([
            'toggle apps',
            'toggle node traffic',
        ]);

        // Admin role
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $adminRole->givePermissionTo(Permission::all());

        // Create a default admin user if none exists
        if (!\App\Models\User::where('email', 'admin@soketi.app')->exists()) {
            $adminUser = \App\Models\User::factory()->create([
                'name' => 'Admin User',
                'email' => 'admin@soketi.app',
                'password' => bcrypt('password'),
            ]);
            $adminUser->assignRole('Admin');
        }
    }
}