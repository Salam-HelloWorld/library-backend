<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BorrowerSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 9; $i++) {
            User::updateOrCreate(
                ['phone' => '091111111' . $i],
                [
                    'name'     => 'salam' . $i,
                    'email'    => 'salam' . $i . '@gmail.com',
                    'password' => Hash::make('1123456789'),
                    'role'     => 'borrower',
                ]
            );
        }
    }
}
