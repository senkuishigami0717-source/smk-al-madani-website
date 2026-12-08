<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Keukeu Nuranti Utami, S.Pd',
                'email' => 'admin@smkalmadani.sch.id',
                'password' => 'admin123',
                'role' => 'admin',
                'jabatan' => 'Administrator',
            ],
            [
                'nama' => 'Dayep Hilman, S.Pd.I',
                'email' => 'guru@smkalmadani.sch.id',
                'password' => 'guru123',
                'role' => 'guru',
                'jabatan' => 'Guru Bahasa Arab',
            ],
            [
                'nama' => 'H. Ucu Zaenal Arifin, S.IP',
                'email' => 'kepsek@smkalmadani.sch.id',
                'password' => 'kepsek123',
                'role' => 'kepsek',
                'jabatan' => 'Kepala Sekolah',
            ],
            [
                'nama' => 'Budi Santoso',
                'email' => 'user@email.com',
                'password' => 'user123',
                'role' => 'pengguna',
                'jabatan' => 'Orang Tua Siswa',
            ],
        ];

        foreach ($users as $user) {
            User::query()->updateOrCreate(
                ['email' => $user['email']],
                [
                    'nama' => $user['nama'],
                    'password' => Hash::make($user['password']),
                    'role' => $user['role'],
                    'jabatan' => $user['jabatan'],
                    'status' => 'aktif',
                ]
            );
        }
    }
}
