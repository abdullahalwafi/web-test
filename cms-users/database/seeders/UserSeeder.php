<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed data user untuk kebutuhan login dan list user.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin STTNF',
                'email' => 'admin@sttnf.ac.id',
            ],
            [
                'name' => 'Mahasiswa STTNF 01',
                'email' => 'mahasiswa01@sttnf.ac.id',
            ],
            [
                'name' => 'Mahasiswa STTNF 02',
                'email' => 'mahasiswa02@sttnf.ac.id',
            ],
            [
                'name' => 'Mahasiswa STTNF 03',
                'email' => 'mahasiswa03@sttnf.ac.id',
            ],
            [
                'name' => 'Mahasiswa STTNF 04',
                'email' => 'mahasiswa04@sttnf.ac.id',
            ],
            [
                'name' => 'Mahasiswa STTNF 05',
                'email' => 'mahasiswa05@sttnf.ac.id',
            ],
            [
                'name' => 'Mahasiswa STTNF 06',
                'email' => 'mahasiswa06@sttnf.ac.id',
            ],
            [
                'name' => 'Mahasiswa STTNF 07',
                'email' => 'mahasiswa07@sttnf.ac.id',
            ],
            [
                'name' => 'Mahasiswa STTNF 08',
                'email' => 'mahasiswa08@sttnf.ac.id',
            ],
            [
                'name' => 'Mahasiswa STTNF 09',
                'email' => 'mahasiswa09@sttnf.ac.id',
            ],
            [
                'name' => 'Mahasiswa STTNF 10',
                'email' => 'mahasiswa10@sttnf.ac.id',
            ],
            [
                'name' => 'Mahasiswa STTNF 11',
                'email' => 'mahasiswa11@sttnf.ac.id',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'profile_image' => null,
                ],
            );
        }
    }
}
