<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $jadwal = Jadwal::query()
            ->where('guru_email', $request->user()->email)
            ->urutHari()
            ->get();

        return view('guru.jadwal', [
            'jadwal' => $jadwal,
            'hariIni' => Jadwal::hariIni(),
            'pageTitle' => 'Jadwal Mengajar',
            'pageSubtitle' => 'Jadwal mengajar mingguan kamu',
            'section' => 'jadwal',
        ]);
    }
}
