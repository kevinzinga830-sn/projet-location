<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'kevinzinga830@gmail.com'],
            [
                'name' => 'Kevin Zinga',
                'password' => Hash::make('kevinbilly'),
            ]
        );
    }
}