<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'user1@example.com'],
            [
                'name' => 'User1',
                'password' => Hash::make('password'),
                'role' => UserRole::User,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'user2@example.com'],
            [
                'name' => 'User2',
                'password' => Hash::make('password'),
                'role' => UserRole::User,
            ],
        );
    }
}