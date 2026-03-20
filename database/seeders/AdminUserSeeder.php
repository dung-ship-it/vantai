<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // SUPERADMIN
        $superadmin = User::firstOrCreate(
            ['email' => 'superadmin@vantai.com'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $superadmin->assignRole('superadmin');

        // ADMIN
        $admin = User::firstOrCreate(
            ['email' => 'admin@vantai.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');

        // ACCOUNTANT
        $accountant = User::firstOrCreate(
            ['email' => 'ketoan@vantai.com'],
            [
                'name'     => 'Kế Toán',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $accountant->assignRole('accountant');

        // DISPATCHER
        $dispatcher = User::firstOrCreate(
            ['email' => 'dieuhhanh@vantai.com'],
            [
                'name'     => 'Điều Hành',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $dispatcher->assignRole('dispatcher');

        // DRIVER
        $driver = User::firstOrCreate(
            ['email' => 'driver@vantai.com'],
            [
                'name'          => 'Lái Xe Test',
                'password'      => Hash::make('password'),
                'is_active'     => true,
                'employee_code' => 'MNV001',
            ]
        );
        $driver->assignRole('driver');

        $this->command->info('✅ Users seeded!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['superadmin', 'superadmin@vantai.com', 'password'],
                ['admin',      'admin@vantai.com',      'password'],
                ['accountant', 'ketoan@vantai.com',     'password'],
                ['dispatcher', 'dieuhhanh@vantai.com',  'password'],
                ['driver',     'driver@vantai.com',     'password'],
            ]
        );
    }
}