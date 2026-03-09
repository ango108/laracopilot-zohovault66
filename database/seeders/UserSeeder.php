<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@nepalestate.com'], [
            'name' => 'Admin User',
            'email' => 'admin@nepalestate.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '9800000001',
            'is_active' => true,
        ]);

        $sellers = [
            ['name' => 'Ram Sharma', 'email' => 'ram@nepalestate.com', 'phone' => '9841234567'],
            ['name' => 'Sita Thapa', 'email' => 'sita@nepalestate.com', 'phone' => '9851234567'],
            ['name' => 'Hari Koirala', 'email' => 'hari@nepalestate.com', 'phone' => '9861234567'],
        ];
        foreach ($sellers as $s) {
            User::updateOrCreate(['email' => $s['email']], array_merge($s, [
                'password' => Hash::make('seller123'),
                'role' => 'seller',
                'is_active' => true,
            ]));
        }

        $buyers = [
            ['name' => 'Priya Paudel', 'email' => 'priya@nepalestate.com', 'phone' => '9811234567'],
            ['name' => 'Bikash Rai', 'email' => 'bikash@nepalestate.com', 'phone' => '9821234567'],
            ['name' => 'Anita Gurung', 'email' => 'anita@nepalestate.com', 'phone' => '9831234567'],
        ];
        foreach ($buyers as $b) {
            User::updateOrCreate(['email' => $b['email']], array_merge($b, [
                'password' => Hash::make('buyer123'),
                'role' => 'buyer',
                'is_active' => true,
            ]));
        }
    }
}