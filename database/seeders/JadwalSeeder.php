<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $guruEmail = 'guru@smkalmadani.sch.id';

        $items = [
            ['hari' => 'Senin', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30', 'kelas' => 'XI PPLG 1', 'mapel' => 'Informatika', 'ruang' => 'Lab Komputer'],
            ['hari' => 'Senin', 'jam_mulai' => '08:30', 'jam_selesai' => '10:00', 'kelas' => 'XII PPLG 2', 'mapel' => 'Pemrograman Web', 'ruang' => 'Lab Komputer'],
            ['hari' => 'Selasa', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30', 'kelas' => 'X MPLB 1', 'mapel' => 'Simulasi Digital', 'ruang' => 'R.101'],
            ['hari' => 'Rabu', 'jam_mulai' => '10:15', 'jam_selesai' => '11:45', 'kelas' => 'XI PPLG 1', 'mapel' => 'Informatika', 'ruang' => 'Lab Komputer'],
            ['hari' => 'Kamis', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30', 'kelas' => 'XII PPLG 2', 'mapel' => 'Pemrograman Web', 'ruang' => 'Lab Komputer'],
            ['hari' => 'Jumat', 'jam_mulai' => '08:30', 'jam_selesai' => '10:00', 'kelas' => 'X MPLB 1', 'mapel' => 'Simulasi Digital', 'ruang' => 'R.101'],
        ];

        foreach ($items as $item) {
            Jadwal::query()->updateOrCreate(
                [
                    'guru_email' => $guruEmail,
                    'hari' => $item['hari'],
                    'jam_mulai' => $item['jam_mulai'],
                ],
                $item + ['guru_email' => $guruEmail]
            );
        }
    }
}
