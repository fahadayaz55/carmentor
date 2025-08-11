<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@car.com',
            'password' => Hash::make('admin123'),
            'role_id' => 1, // Admin role
             'phone' => '',
    'address'=> '',
    'city'=> '',
            'email_verified_at' => now(),
        ]);
    }
}
