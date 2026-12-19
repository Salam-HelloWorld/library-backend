<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['phone' => '0900000000'], // رقم صاحب المكتبة
            [
                'name' => 'Library Owner',
                'password' => Hash::make('password123'),
                 'email'    => 'owner@library.com',
                'role' => 'owner',
            ]
        );
    }
}
