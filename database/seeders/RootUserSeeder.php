<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RootUserSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure super_admin role exists
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);

        // Create Root User
        $user = User::firstOrCreate(
            ['email' => 'root@tdc.gh'],
            [
                'name' => 'Root Admin',
                'username' => 'root',
                'password' => Hash::make('password'), // User should change this immediately
                'email_verified_at' => now(),
            ]
        );

        // Ensure username is set if user already existed
        if (!$user->username) {
            $user->update(['username' => 'root']);
        }

        // Assign super_admin role
        if (! $user->hasRole('super_admin')) {
            $user->assignRole($role);
        }

        $this->command->info("Root user created (root@tdc.gh) and assigned super_admin role.");
    }
}
