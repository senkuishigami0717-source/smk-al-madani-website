<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $berita = Berita::query()
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('kepsek.berita', [
            'berita' => $berita,
            'pageTitle' => 'Semua Berita',
            'pageSubtitle' => 'Daftar semua berita sekolah',
            'section' => 'berita',
        ]);
    }
}
