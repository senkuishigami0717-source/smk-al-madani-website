<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Berita;
use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Nilai;
use App\Models\Pesan;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalNilai = Nilai::query()->count();
        $rataSekolah = $totalNilai > 0
            ? (int) round((float) Nilai::query()->avg(DB::raw('(tugas + uts + uas) / 3')))
            : 0;

        $totalAbsensi = Absensi::query()->count();
        $totalHadir = Absensi::query()->where('status', 'hadir')->count();
        $persenHadir = $totalAbsensi > 0 ? (int) round(($totalHadir / $totalAbsensi) * 100) : 0;

        $warna = ['blue', 'green', 'orange'];
        $performa = Jurusan::query()
            ->orderBy('urutan')
            ->get()
            ->values()
            ->map(function (Jurusan $jurusan, int $index) use ($warna): array {
                $siswaIds = Siswa::query()->where('jurusan', $jurusan->nama)->pluck('id');
                $rata = 0;

                if ($siswaIds->isNotEmpty()) {
                    $rata = (int) round((float) Nilai::query()
                        ->whereIn('siswa_id', $siswaIds)
                        ->avg(DB::raw('(tugas + uts + uas) / 3')));
                }

                return [
                    'nama' => $jurusan->nama,
                    'siswa' => $siswaIds->count(),
                    'rata' => $rata,
                    'warna' => $warna[$index % count($warna)],
                ];
            });

        $data = [
            'siswa' => Siswa::query()->count(),
            'guru' => Guru::query()->count(),
            'rata' => $rataSekolah,
            'kehadiran' => $persenHadir,
            'performa' => $performa,
            'berita' => Berita::query()->count(),
            'pesan' => Pesan::query()->count(),
            'nilai' => $totalNilai,
            'absensi' => $totalAbsensi,
        ];

        return view('kepsek.dashboard', [
            'data' => $data,
            'pageTitle' => 'Dashboard Kepala Sekolah',
            'pageSubtitle' => 'Monitor seluruh aktivitas sekolah',
            'section' => 'dashboard',
        ]);
    }
}
