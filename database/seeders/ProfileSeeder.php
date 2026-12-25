<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $profiles = [
            [
                'phone'   => '0900000000',
                'address' => 'Damascus - Al-Salihiyah',
                'bio'     => 'Founder and manager of Book In Library.',
            ],
            [
                'phone'   => '0911111111',
                'address' => 'Damascus - Mazzeh',
                'bio'     => 'Software engineering student and avid reader of novels and tech books.',
            ],
            [
                'phone'   => '0911111112',
                'address' => 'Damascus - Malki',
                'bio'     => 'Passionate about Arabic literature and history.',
            ],
            [
                'phone'   => '0911111113',
                'address' => 'Damascus - Abu Rummaneh',
                'bio'     => 'Interested in self-development and science books.',
            ],
            [
                'phone'   => '0911111114',
                'address' => 'Damascus - Kafr Souseh',
                'bio'     => 'Book lover exploring philosophy and classic novels.',
            ],
            [
                'phone'   => '0911111115',
                'address' => 'Damascus - Shaalan',
                'bio'     => 'Developer who enjoys clean code and algorithms.',
            ],
            [
                'phone'   => '0911111116',
                'address' => 'Damascus - Midan',
                'bio'     => 'Reading daily to learn something new.',
            ],
        ];

        foreach ($profiles as $data) {
            $user = User::where('phone', $data['phone'])->first();

            if ($user === null) {
                continue;
            }

            Profile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'address'       => $data['address'],
                    'date_of_birth' => null,
                    'bio'           => $data['bio'],
                    'image'         => null,
                ]
            );
        }
    }
}