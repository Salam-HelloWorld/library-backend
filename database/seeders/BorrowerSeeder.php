<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BorrowerSeeder extends Seeder
{
    public function run(): void
    {
        $borrowers = [
            ['name' => 'Salam Rahmah',    'phone' => '0911111111', 'email' => 'salam1@gmail.com'],
            ['name' => 'Samia Yassin',    'phone' => '0911111112', 'email' => 'salam2@gmail.com'],
            ['name' => 'Nour Rajab',   'phone' => '0911111113', 'email' => 'salam3@gmail.com'],
            ['name' => 'Rowan Al-sheikh-Ali',     'phone' => '0911111114', 'email' => 'salam4@gmail.com'],
            ['name' => 'Ruba Safsaf',  'phone' => '0911111115', 'email' => 'salam5@gmail.com'],
            ['name' => 'Youssef Al-Din',     'phone' => '0911111116', 'email' => 'salam6@gmail.com'],
            ['name' => 'Rami Darwish',    'phone' => '0911111117', 'email' => 'salam7@gmail.com'],
            ['name' => 'Maya Suleiman',   'phone' => '0911111118', 'email' => 'salam8@gmail.com'],
            ['name' => 'Tarek Al-Shami',  'phone' => '0911111119', 'email' => 'salam9@gmail.com'],
        ];

        foreach ($borrowers as $borrower) {
            User::updateOrCreate(
                ['phone' => $borrower['phone']],
                [
                    'name'     => $borrower['name'],
                    'email'    => $borrower['email'],
                    'password' => Hash::make('1123456789'),
                    'role'     => 'borrower',
                ]
            );
        }
    }
}