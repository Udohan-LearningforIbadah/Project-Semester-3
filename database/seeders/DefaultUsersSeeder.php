<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DefaultUsersSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@a.a'],
            [
                'name' => 'Admin Account',
                'password' => Hash::make(env('ADMIN_PASSWORD')),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@a.a'],
            [
                'name' => 'User Account',
                'password' => Hash::make('secret123'),
                'role' => 'user',
            ]
        );
    }
}
