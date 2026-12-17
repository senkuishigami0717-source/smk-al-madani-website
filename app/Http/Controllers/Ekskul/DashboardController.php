<?php

namespace App\Http\Controllers\Ekskul;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $ekskul = $request->user()->ekskul;

        if ($ekskul) {
            $ekskul->loadCount('fotos');
            $ekskul->load(['fotos' => fn ($query) => $query->take(4)]);
        }

        return view('ekskul.dashboard', [
            'ekskul' => $ekskul,
            'jumlahFoto' => $ekskul?->fotos_count ?? 0,
            'pageTitle' => 'Dashboard Ekskul',
            'pageSubtitle' => $ekskul
                ? 'Kelola profil, info pendaftaran, dan galeri foto '.$ekskul->nama
                : 'Akun belum terhubung dengan data ekstrakurikuler',
            'section' => 'dashboard',
        ]);
    }
}
