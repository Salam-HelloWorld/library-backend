<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['phone' => '0900000000'],
            [
                'name'     => 'Saeed Ali',
                'email'    => 'owner@library.com',
                'password' => Hash::make('password123'),
                'role'     => 'owner',
            ]
        );
    }
}