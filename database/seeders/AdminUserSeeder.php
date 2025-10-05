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
        //
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Portfolio Admin',
                // CHANGE this password immediately after first login
                'password' => Hash::make('password123'),
                'is_admin' => true,
            ]
        );
    }
}
