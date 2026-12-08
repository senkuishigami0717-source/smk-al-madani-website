<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $guru = User::query()
            ->where('role', 'guru')
            ->orderBy('nama')
            ->get();

        $filterGuru = trim((string) $request->query('guru_email', ''));
        $filterHari = trim((string) $request->query('hari', ''));

        $jadwal = Jadwal::query()
            ->with('guru')
            ->when($filterGuru !== '', fn ($query) => $query->where('guru_email', $filterGuru))
            ->when(in_array($filterHari, Jadwal::HARI, true), fn ($query) => $query->where('hari', $filterHari))
            ->orderBy('guru_email')
            ->urutHari()
            ->paginate(50)
            ->withQueryString();

        return view('kepsek.jadwal', [
            'jadwal' => $jadwal,
            'guru' => $guru,
            'filterGuru' => $filterGuru,
            'filterHari' => $filterHari,
            'hariOptions' => Jadwal::HARI,
            'totalJadwal' => Jadwal::query()->count(),
            'totalGuru' => Jadwal::query()->distinct()->count('guru_email'),
            'totalHariIni' => Jadwal::query()->where('hari', Jadwal::hariIni())->count(),
            'pageTitle' => 'Jadwal Pelajaran',
            'pageSubtitle' => 'Pantau seluruh jadwal mengajar guru',
            'section' => 'jadwal',
        ]);
    }
}
