<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles if they don't exist
        $roles = ['super_admin', 'admin', 'staff', 'customer'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Create admin users and assign roles
        $superAdmin = User::factory()->create([
            'full_name' => 'superadmin',
            'email' => 'superadmin@gmail.com',
        ]);
        $superAdmin->assignRole('super_admin');

        $admin = User::factory()->create([
            'full_name' => 'admin',
            'email' => 'admin@gmail.com',
        ]);
        $admin->assignRole('admin');

        // Create multiple staff
        User::factory(3)->create()->each(function ($user) {
            $user->assignRole('staff');
        });

        // Create multiple customers
        User::factory(5)->create()->each(function ($user) {
            $user->assignRole('customer');
        });
    }
}
