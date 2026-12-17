<?php

namespace App\Http\Controllers\Ekskul;

use App\Http\Controllers\Controller;
use App\Models\Ekskul;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilController extends Controller
{
    private const KATEGORI = ['Akademik', 'Olahraga', 'Seni', 'Organisasi', 'Keagamaan', 'Sosial'];

    public function __construct(private readonly ImageService $images)
    {
    }

    public function edit(Request $request): View
    {
        return view('ekskul.profil', [
            'ekskul' => $this->ekskul($request),
            'kategoriOptions' => self::KATEGORI,
            'pageTitle' => 'Profil Ekskul',
            'pageSubtitle' => 'Perbarui nama, kategori, deskripsi, dan foto ekstrakurikuler',
            'section' => 'profil-ekskul',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $ekskul = $this->ekskul($request);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(self::KATEGORI)],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'gambar' => ['nullable', 'string', 'max:255'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'nama.required' => 'Nama ekskul wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'gambar_file.image' => 'File harus berupa gambar.',
            'gambar_file.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            'gambar_file.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        if ($request->hasFile('gambar_file')) {
            $this->images->delete($ekskul->gambar);
            $data['gambar'] = $this->images->store($request->file('gambar_file'), 'uploads/ekskul');
        } else {
            $manual = trim((string) ($data['gambar'] ?? ''));
            $data['gambar'] = $manual !== '' ? $manual : ($ekskul->gambar ?: 'images/ekskul/english-club.png');
        }

        $ekskul->update([
            'nama' => $data['nama'],
            'kategori' => $data['kategori'],
            'deskripsi' => $data['deskripsi'],
            'gambar' => $data['gambar'],
        ]);

        return redirect()->route('ekskul.profil.edit')->with('success', 'Profil ekskul berhasil diperbarui dan langsung tampil di website.');
    }

    private function ekskul(Request $request): Ekskul
    {
        $ekskul = $request->user()->ekskul;

        abort_if(! $ekskul, 404, 'Akun ini belum terhubung ke data ekstrakurikuler.');

        return $ekskul;
    }
}
