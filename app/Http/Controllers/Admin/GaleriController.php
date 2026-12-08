<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function __construct(private readonly ImageService $images)
    {
    }

    public function index(Request $request): View
    {
        $galeri = Galeri::query()->latest('id')->get();
        $editing = $request->integer('edit') ? Galeri::query()->find($request->integer('edit')) : null;

        return view('admin.galeri', [
            'galeri' => $galeri,
            'editing' => $editing,
            'creating' => $request->boolean('create'),
            'pageTitle' => 'Kelola Galeri',
            'pageSubtitle' => 'Kelola foto kegiatan sekolah',
            'section' => 'galeri',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['gambar'] = $this->resolveImage($request, null);

        Galeri::query()->create($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil disimpan!');
    }

    public function update(Request $request, Galeri $galeri): RedirectResponse
    {
        $data = $this->validated($request);
        $data['gambar'] = $this->resolveImage($request, $galeri->gambar);

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil diperbarui!');
    }

    public function destroy(Galeri $galeri): RedirectResponse
    {
        $this->images->delete($galeri->gambar);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'kategori' => ['required', Rule::in(['akademik', 'olahraga', 'seni', 'kegiatan', 'upacara'])],
            'gambar' => ['nullable', 'string', 'max:255'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'judul.required' => 'Judul foto wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'gambar_file.image' => 'File harus berupa gambar.',
            'gambar_file.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);
    }

    private function resolveImage(Request $request, ?string $current): string
    {
        if ($request->hasFile('gambar_file')) {
            $this->images->delete($current);

            return $this->images->store($request->file('gambar_file'), 'uploads/galeri');
        }

        $manual = trim((string) $request->input('gambar', ''));

        return $manual !== '' ? $manual : ($current ?: 'images/galeri-1.jpg');
    }
}
