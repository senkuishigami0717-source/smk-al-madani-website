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
            'statusOptions' => Ekskul::STATUS_PENDAFTARAN,
            'pageTitle' => 'Profil Ekskul',
            'pageSubtitle' => 'Perbarui identitas, info pendaftaran, kegiatan, prestasi, dan foto ekstrakurikuler',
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
            'pembina' => ['nullable', 'string', 'max:150'],
            'jadwal' => ['nullable', 'string', 'max:150'],
            'status_pendaftaran' => ['required', Rule::in(Ekskul::STATUS_PENDAFTARAN)],
            'kegiatan_rutin' => ['nullable', 'string', 'max:2000'],
            'prestasi' => ['nullable', 'string', 'max:2000'],
            'manfaat' => ['nullable', 'string', 'max:1000'],
            'kontak_pendaftaran' => ['nullable', 'url', 'max:255'],
            'gambar' => ['nullable', 'string', 'max:255'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'nama.required' => 'Nama ekskul wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'pembina.max' => 'Nama pembina maksimal 150 karakter.',
            'jadwal.max' => 'Jadwal maksimal 150 karakter.',
            'status_pendaftaran.required' => 'Status pendaftaran wajib dipilih.',
            'status_pendaftaran.in' => 'Status pendaftaran tidak valid.',
            'kegiatan_rutin.max' => 'Daftar kegiatan rutin maksimal 2000 karakter.',
            'prestasi.max' => 'Daftar prestasi maksimal 2000 karakter.',
            'manfaat.max' => 'Daftar manfaat maksimal 1000 karakter.',
            'kontak_pendaftaran.url' => 'Link pendaftaran harus berupa URL yang valid (contoh: https://wa.me/6282114810277).',
            'kontak_pendaftaran.max' => 'Link pendaftaran maksimal 255 karakter.',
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
            'pembina' => $this->cleanText($data['pembina'] ?? null),
            'jadwal' => $this->cleanText($data['jadwal'] ?? null),
            'status_pendaftaran' => $data['status_pendaftaran'],
            'kegiatan_rutin' => $this->cleanLines($data['kegiatan_rutin'] ?? null),
            'prestasi' => $this->cleanLines($data['prestasi'] ?? null),
            'manfaat' => $this->cleanLines($data['manfaat'] ?? null),
            'kontak_pendaftaran' => $this->cleanText($data['kontak_pendaftaran'] ?? null),
            'gambar' => $data['gambar'],
        ]);

        return redirect()->route('ekskul.profil.edit')->with('success', 'Profil ekskul berhasil diperbarui dan langsung tampil di website.');
    }

    private function cleanText(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value !== '' ? $value : null;
    }

    private function cleanLines(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $lines = collect(preg_split('/\r\n|\r|\n/', $value) ?: [])
            ->map(fn (string $line) => trim($line))
            ->filter(fn (string $line) => $line !== '')
            ->values();

        return $lines->isEmpty() ? null : $lines->implode("\n");
    }

    private function ekskul(Request $request): Ekskul
    {
        $ekskul = $request->user()->ekskul;

        abort_if(! $ekskul, 404, 'Akun ini belum terhubung ke data ekstrakurikuler.');

        return $ekskul;
    }
}
