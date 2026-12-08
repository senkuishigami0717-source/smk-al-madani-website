<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = request()->user();
        $nilai = Nilai::query()->where('guru_email', $user->email);
        $absensi = Absensi::query()->where('guru_email', $user->email);

        $totalAbsensi = (clone $absensi)->count();
        $hadir = (clone $absensi)->where('status', 'hadir')->count();

        $jadwalHariIni = Jadwal::query()
            ->where('guru_email', $user->email)
            ->where('hari', Jadwal::hariIni())
            ->orderBy('jam_mulai')
            ->get();

        $data = [
            'siswa' => Siswa::query()->count(),
            'nilai' => (clone $nilai)->count(),
            'kehadiran' => $totalAbsensi > 0 ? (int) round(($hadir / $totalAbsensi) * 100) : 100,
            'jadwal_hari_ini' => $jadwalHariIni->count(),
        ];

        return view('guru.dashboard', [
            'data' => $data,
            'jadwalHariIni' => $jadwalHariIni,
            'hariIni' => Jadwal::hariIni(),
            'pageTitle' => 'Dashboard Guru',
            'pageSubtitle' => 'Kelola kelas dan siswa kamu di sini',
            'section' => 'dashboard',
        ]);
    }
}
