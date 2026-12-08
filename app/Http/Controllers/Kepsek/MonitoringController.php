<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function guru(): View
    {
        $guru = User::query()
            ->where('role', 'guru')
            ->withCount(['nilais', 'absensis'])
            ->orderBy('nama')
            ->get();

        return view('kepsek.monitoring-guru', [
            'guru' => $guru,
            'pageTitle' => 'Monitoring Guru',
            'pageSubtitle' => 'Pantau aktivitas guru di sistem',
            'section' => 'monitoring-guru',
        ]);
    }

    public function siswa(): View
    {
        $siswa = Siswa::query()
            ->withCount([
                'absensis',
                'absensis as absensis_hadir_count' => fn ($query) => $query->where('status', 'hadir'),
                'absensis as absensis_izin_count' => fn ($query) => $query->where('status', 'izin'),
                'absensis as absensis_sakit_count' => fn ($query) => $query->where('status', 'sakit'),
                'absensis as absensis_alpha_count' => fn ($query) => $query->where('status', 'alpha'),
            ])
            ->orderBy('kelas')
            ->orderBy('nama')
            ->paginate(25)
            ->withQueryString();

        return view('kepsek.monitoring-siswa', [
            'siswa' => $siswa,
            'pageTitle' => 'Monitoring Siswa',
            'pageSubtitle' => 'Rekap kehadiran seluruh siswa',
            'section' => 'monitoring-siswa',
        ]);
    }
}
