<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'hr@example.com'],
            [
                'name' => 'HR User',
                'password' => Hash::make('password'),
                'role' => 'hr',
            ]
        );

        User::updateOrCreate(
            ['email' => 'finansial@example.com'],
            [
                'name' => 'Finansial User',
                'password' => Hash::make('password'),
                'role' => 'finansial',
            ]
        );
    }
}
