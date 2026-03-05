<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Demo User
        User::updateOrCreate(
            ['email' => 'user@developer.com'],
            [
                'first_name' => 'Dev',
                'last_name' => 'User',
                'user_name' => 'dev-user',
                'mobile_number' => '9876543210',
                'password' => Hash::make('Password@123'),
                'status' => 'Active',
                'user_type' => 'User',
            ]
        );

        // Demo Admin
        Admin::updateOrCreate(
            ['email' => 'admin@developer.com'],
            [
                'first_name' => 'Dev    ',
                'last_name' => 'Admin',
                'user_name' => 'dev-admin',
                'mobile_number' => '9876543210',
                'password' => Hash::make('Password@123'),
                'status' => 'Active',
                'admin_type' => 'SuperAdmin',
            ]
        );
    }
}
