<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'admin@QARVEXA.com'],
            [
                'name' => 'Admin QARVEXA',
                'password' => Hash::make('admin123'),
            ],
        );

        $user->adminRecord()->firstOrCreate([]);
    }
}