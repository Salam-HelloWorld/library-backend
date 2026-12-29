<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $profiles = [
            [
                'phone'   => '0900000000',
                'address' => 'Damascus - Al-Salihiyah',
                'bio'     => 'Founder and manager of Book In Library.',
                'image'   => 'profiles/user1.png',
            ],
            [
                'phone'   => '0911111111',
                'address' => 'Damascus - Mazzeh',
                'bio'     => 'Software engineering student and avid reader of novels and tech books.',
                'image'   => 'profiles/user2.png',
            ],
            [
                'phone'   => '0911111112',
                'address' => 'Damascus - Malki',
                'bio'     => 'Passionate about Arabic literature and history.',
                'image'   => 'profiles/user3.png',
            ],
            [
                'phone'   => '0911111113',
                'address' => 'Damascus - Abu Rummaneh',
                'bio'     => 'Interested in self-development and science books.',
                'image'   => 'profiles/user4.png',
            ],
            [
                'phone'   => '0911111114',
                'address' => 'Damascus - Kafr Souseh',
                'bio'     => 'Book lover exploring philosophy and classic novels.',
                'image'   => 'profiles/user5.png',
            ],
            [
                'phone'   => '0911111115',
                'address' => 'Damascus - Shaalan',
                'bio'     => 'Developer who enjoys clean code and algorithms.',
                'image'   => 'profiles/user6.png',
            ],
            [
                'phone'   => '0911111116',
                'address' => 'Damascus - Midan',
                'bio'     => 'Reading daily to learn something new.',
                'image'   => 'profiles/user7.png',
            ],
            [
                'phone'   => '0911111117',
                'address' => 'Damascus - Shaghor',
                'bio'     => 'Passionate reader exploring new genres and borrowing books regularly.',
                'image'   => 'profiles/user8.png',
            ],
        ];

        $storageDir = storage_path('app/public/profiles');
        File::ensureDirectoryExists($storageDir);

        foreach ($profiles as $data) {
            $user = User::where('phone', $data['phone'])->first();

            if ($user === null) {
                continue;
            }

            $imagePath = null;

            if (!empty($data['image'])) {
                $filename    = basename($data['image']);
                $source      = database_path('seeders/profiles/' . $filename);
                $destination = $storageDir . DIRECTORY_SEPARATOR . $filename;

                if (File::exists($source)) {
                    File::copy($source, $destination);
                    $imagePath = $data['image'];
                }
            }

            Profile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'address'       => $data['address'],
                    'date_of_birth' => null,
                    'bio'           => $data['bio'],
                    'image'         => $imagePath,
                ]
            );
        }
    }
}