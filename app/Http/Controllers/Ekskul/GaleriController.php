<?php

namespace App\Http\Controllers\Ekskul;

use App\Http\Controllers\Controller;
use App\Models\Ekskul;
use App\Models\EkskulFoto;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GaleriController extends Controller
{
    private const MAX_FOTO = 40;

    private const MAX_UPLOAD_SEKALI = 10;

    public function __construct(private readonly ImageService $images)
    {
    }

    public function index(Request $request): View
    {
        $ekskul = $this->ekskul($request);
        $fotos = $ekskul->fotos()->get();

        return view('ekskul.galeri', [
            'ekskul' => $ekskul,
            'fotos' => $fotos,
            'maxFoto' => self::MAX_FOTO,
            'pageTitle' => 'Galeri Foto Ekskul',
            'pageSubtitle' => 'Unggah dan kelola foto kegiatan '.$ekskul->nama,
            'section' => 'galeri-ekskul',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ekskul = $this->ekskul($request);

        if ($ekskul->fotos()->count() >= self::MAX_FOTO) {
            return back()->withErrors(['foto' => 'Galeri sudah mencapai batas maksimal '.self::MAX_FOTO.' foto. Hapus foto lama sebelum mengunggah yang baru.']);
        }

        $data = $request->validate([
            'foto' => ['required', 'array', 'min:1', 'max:'.self::MAX_UPLOAD_SEKALI],
            'foto.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'keterangan' => ['nullable', 'string', 'max:200'],
        ], [
            'foto.required' => 'Pilih minimal satu foto untuk diunggah.',
            'foto.array' => 'Format unggahan foto tidak valid.',
            'foto.min' => 'Pilih minimal satu foto untuk diunggah.',
            'foto.max' => 'Maksimal '.self::MAX_UPLOAD_SEKALI.' foto sekali unggah.',
            'foto.*.image' => 'File harus berupa gambar.',
            'foto.*.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            'foto.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
            'keterangan.max' => 'Keterangan maksimal 200 karakter.',
        ]);

        $sisaKuota = self::MAX_FOTO - $ekskul->fotos()->count();
        $files = array_slice($request->file('foto', []), 0, max(0, $sisaKuota));

        if ($files === []) {
            return back()->withErrors(['foto' => 'Galeri sudah mencapai batas maksimal '.self::MAX_FOTO.' foto.']);
        }

        $keterangan = trim((string) ($data['keterangan'] ?? ''));
        $urutan = (int) $ekskul->fotos()->max('urutan') + 1;

        foreach ($files as $file) {
            $ekskul->fotos()->create([
                'gambar' => $this->images->store($file, 'uploads/ekskul/galeri'),
                'keterangan' => $keterangan !== '' ? $keterangan : null,
                'urutan' => $urutan++,
            ]);
        }

        $jumlah = count($files);

        return redirect()->route('ekskul.galeri.index')->with('success', $jumlah.' foto berhasil diunggah ke galeri '.$ekskul->nama.'.');
    }

    public function update(Request $request, EkskulFoto $foto): RedirectResponse
    {
        $ekskul = $this->ekskul($request);
        abort_if($foto->ekskul_id !== $ekskul->id, 403, 'Foto ini bukan milik ekskul Anda.');

        $data = $request->validate([
            'keterangan' => ['nullable', 'string', 'max:200'],
        ], [
            'keterangan.max' => 'Keterangan maksimal 200 karakter.',
        ]);

        $keterangan = trim((string) ($data['keterangan'] ?? ''));
        $foto->update(['keterangan' => $keterangan !== '' ? $keterangan : null]);

        return redirect()->route('ekskul.galeri.index')->with('success', 'Keterangan foto berhasil diperbarui.');
    }

    public function destroy(Request $request, EkskulFoto $foto): RedirectResponse
    {
        $ekskul = $this->ekskul($request);
        abort_if($foto->ekskul_id !== $ekskul->id, 403, 'Foto ini bukan milik ekskul Anda.');

        $this->images->delete($foto->gambar);
        $foto->delete();

        return redirect()->route('ekskul.galeri.index')->with('success', 'Foto berhasil dihapus dari galeri.');
    }

    private function ekskul(Request $request): Ekskul
    {
        $ekskul = $request->user()->ekskul;

        abort_if(! $ekskul, 404, 'Akun ini belum terhubung ke data ekstrakurikuler.');

        return $ekskul;
    }
}
