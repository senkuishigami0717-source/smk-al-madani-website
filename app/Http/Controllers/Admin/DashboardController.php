<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Guru;
use App\Models\Pesan;
use App\Models\Statistik;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statistik = Statistik::current();
        $lastBerita = Berita::query()->latest('tanggal')->first();

        $data = [
            'siswa' => $statistik->siswa,
            'guru' => Guru::query()->count(),
            'berita' => Berita::query()->count(),
            'galeri' => Galeri::query()->count(),
            'pesan_baru' => Pesan::query()->baru()->count(),
            'pengguna' => User::query()->count(),
            'last_berita' => $lastBerita,
            'statistik' => $statistik,
        ];

        return view('admin.dashboard', [
            'data' => $data,
            'pageTitle' => 'Dashboard Administrator',
            'pageSubtitle' => 'Kelola seluruh konten website dari sini',
        ]);
    }
}
