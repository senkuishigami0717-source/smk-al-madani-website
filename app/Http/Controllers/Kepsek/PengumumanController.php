<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Support\Html;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function index(): View
    {
        return view('kepsek.pengumuman', [
            'pageTitle' => 'Buat Pengumuman',
            'pageSubtitle' => 'Kirim pengumuman resmi sekolah',
            'section' => 'pengumuman',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(['PENGUMUMAN', 'KEGIATAN', 'AKADEMIK'])],
            'isi' => ['required', 'string', 'max:10000'],
        ], [
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'isi.required' => 'Isi pengumuman wajib diisi.',
        ]);

        Berita::query()->create([
            'judul' => $data['judul'],
            'kategori' => $data['kategori'],
            'tanggal' => now()->toDateString(),
            'ringkasan' => 'Pengumuman resmi dari Kepala Sekolah',
            'gambar' => 'images/galeri-1.jpg',
            'konten' => Html::clean(
                '<p>'.nl2br(e($data['isi'])).'</p>'
                .'<p><em>— '.e($request->user()->nama).', Kepala Sekolah</em></p>'
            ),
            'status' => 'published',
            'penulis' => $request->user()->nama,
        ]);

        return redirect()->route('kepsek.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dikirim! Cek di halaman Berita website.');
    }
}
