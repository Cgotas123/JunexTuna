<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Create or update admin user
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('12345678'),
                'is_admin' => true,
            ]
        );

        // Create or update employee user
        User::updateOrCreate(
            ['email' => 'employee@gmail.com'],
            [
                'name' => 'Employee User',
                'password' => Hash::make('12345678'),
                'is_admin' => false,
            ]
        );

        $this->command->info('Users seeded successfully!');
    }
}