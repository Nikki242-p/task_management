<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'view tasks',
            'create tasks',
            'edit tasks',
            'delete tasks',
            'view users',
            'create users',
            'edit users',
            'delete users',
        ];

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $adminRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
        $managerRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'manager']);
        $userRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'user']);

        // Assign permissions to roles
        $adminRole->givePermissionTo($permissions);
        
        $managerRole->givePermissionTo([
            'view tasks',
            'create tasks',
            'edit tasks',
            'delete tasks',
            'view users',
        ]);
        
        $userRole->givePermissionTo([
            'view tasks',
            'create tasks',
            'edit tasks',
        ]);

        // Create admin user
        $admin = \App\Models\User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => \Hash::make('password'),
            ]
        );
        $admin->assignRole('admin');

        // Create manager user
        $manager = \App\Models\User::firstOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Manager User',
                'password' => \Hash::make('password'),
            ]
        );
        $manager->assignRole('manager');

        // Create regular user
        $user = \App\Models\User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Regular User',
                'password' => \Hash::make('password'),
            ]
        );
        $user->assignRole('user');
    }
}
