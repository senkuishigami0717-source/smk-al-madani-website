<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nis' => '2024001', 'nama' => 'Ahmad Rizky', 'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'L'],
            ['nis' => '2024002', 'nama' => 'Siti Nurhaliza', 'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'P'],
            ['nis' => '2024003', 'nama' => 'Budi Setiawan', 'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'L'],
            ['nis' => '2024004', 'nama' => 'Dewi Lestari', 'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'P'],
            ['nis' => '2024005', 'nama' => 'Eko Prasetyo', 'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'L'],
        ];

        foreach ($items as $item) {
            Siswa::query()->updateOrCreate(['nis' => $item['nis']], $item);
        }

        $nilais = [
            ['nis' => '2024001', 'mapel' => 'Informatika', 'tugas' => 85, 'uts' => 80, 'uas' => 88],
            ['nis' => '2024002', 'mapel' => 'Informatika', 'tugas' => 90, 'uts' => 85, 'uas' => 92],
            ['nis' => '2024003', 'mapel' => 'Informatika', 'tugas' => 78, 'uts' => 75, 'uas' => 80],
        ];

        foreach ($nilais as $item) {
            $siswa = Siswa::query()->where('nis', $item['nis'])->first();
            if (! $siswa) {
                continue;
            }

            Nilai::query()->updateOrCreate(
                ['siswa_id' => $siswa->id, 'mapel' => $item['mapel'], 'semester' => 'Ganjil'],
                [
                    'tugas' => $item['tugas'],
                    'uts' => $item['uts'],
                    'uas' => $item['uas'],
                    'guru_email' => 'guru@smkalmadani.sch.id',
                ]
            );
        }

        $absensis = [
            ['nis' => '2024001', 'status' => 'hadir'],
            ['nis' => '2024002', 'status' => 'hadir'],
            ['nis' => '2024003', 'status' => 'izin'],
            ['nis' => '2024004', 'status' => 'sakit'],
            ['nis' => '2024005', 'status' => 'hadir'],
        ];

        foreach ($absensis as $item) {
            $siswa = Siswa::query()->where('nis', $item['nis'])->first();
            if (! $siswa) {
                continue;
            }

            Absensi::query()->updateOrCreate(
                ['siswa_id' => $siswa->id, 'tanggal' => '2026-01-15'],
                [
                    'status' => $item['status'],
                    'guru_email' => 'guru@smkalmadani.sch.id',
                ]
            );
        }
    }
}
