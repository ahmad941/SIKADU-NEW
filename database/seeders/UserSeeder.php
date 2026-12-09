<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'username' => 'admin',
                'name' => 'Administrator',
                'email' => 'admin@sikadu.local',
                'password' => Hash::make('password'),
                'role' => 'administrator',
            ],
            [
                'username' => 'kader',
                'name' => 'Kader Posyandu',
                'email' => 'kader@sikadu.local',
                'password' => Hash::make('password'),
                'role' => 'kader',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['username' => $user['username']],
                $user
            );
        }
    }
}
