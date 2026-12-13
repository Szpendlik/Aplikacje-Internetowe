<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['login' => 'admin'],
            [
                'name'     => 'Administrator',
                'role'     => 'admin',
                'password' => Hash::make('admin'),
            ]
        );

        User::firstOrCreate(
            ['login' => 'user'],
            [
                'name'     => 'Użytkownik',
                'role'     => 'user',
                'password' => Hash::make('user'),
            ]
        );
    }
}
