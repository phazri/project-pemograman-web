<?php

namespace Database\Seeders;

use App\Models\Biodata;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Akun demo: mahasiswa@example.com / password123
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'mahasiswa@example.com'],
            [
                'name' => 'Mahasiswa D3',
                'password' => Hash::make('password123'),
            ]
        );

        $data = [
            [
                'nim' => 'D32021001',
                'nama_lengkap' => 'Andi Pratama',
                'program_studi' => 'TI',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2003-04-15',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 12, Bandung',
            ],
            [
                'nim' => 'D32021002',
                'nama_lengkap' => 'Siti Nurhaliza',
                'program_studi' => 'SI',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2004-07-22',
                'no_hp' => '085678901234',
                'alamat' => 'Jl. Cendana No. 8, Bandung',
            ],
            [
                'nim' => 'D32021003',
                'nama_lengkap' => 'Rizky Ramadhan',
                'program_studi' => 'MI',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2003-11-05',
                'no_hp' => '082112345678',
                'alamat' => 'Jl. Melati No. 21, Bandung',
            ],
        ];

        foreach ($data as $item) {
            Biodata::firstOrCreate(
                ['nim' => $item['nim']],
                $item + ['user_id' => $user->id]
            );
        }
    }
}
