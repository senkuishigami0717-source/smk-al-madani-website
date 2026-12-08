<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Siswa;
use App\Support\Html;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function index(): View
    {
        return view('guru.pengumuman', [
            'kelasOptions' => Siswa::query()->distinct()->orderBy('kelas')->pluck('kelas'),
            'pageTitle' => 'Buat Pengumuman',
            'pageSubtitle' => 'Kirim pengumuman ke siswa',
            'section' => 'pengumuman',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:50'],
            'isi' => ['required', 'string', 'max:5000'],
        ], [
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'kelas.required' => 'Pilih kelas tujuan.',
            'isi.required' => 'Isi pengumuman wajib diisi.',
        ]);

        $isi = nl2br(e($data['isi']));

        Berita::query()->create([
            'judul' => $data['judul'],
            'kategori' => 'PENGUMUMAN',
            'tanggal' => now()->toDateString(),
            'ringkasan' => '[Untuk '.$data['kelas'].'] Pengumuman dari Guru',
            'gambar' => 'images/galeri-1.jpg',
            'konten' => Html::clean(
                '<p><strong>Untuk: '.e($data['kelas']).'</strong></p>'
                .'<p>'.$isi.'</p>'
                .'<p><em>— '.e($request->user()->nama).'</em></p>'
            ),
            'status' => 'published',
            'penulis' => $request->user()->nama,
        ]);

        return redirect()->route('guru.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dikirim! Cek di halaman Berita website.');
    }
}
