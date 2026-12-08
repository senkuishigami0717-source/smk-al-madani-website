<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ekskul;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EkskulController extends Controller
{
    public function __construct(private readonly ImageService $images)
    {
    }

    public function index(Request $request): View
    {
        $ekskul = Ekskul::query()->orderBy('kategori')->orderBy('nama')->get();
        $editing = $request->integer('edit') ? Ekskul::query()->find($request->integer('edit')) : null;

        return view('admin.ekskul', [
            'ekskul' => $ekskul,
            'editing' => $editing,
            'creating' => $request->boolean('create'),
            'pageTitle' => 'Ekstrakurikuler',
            'pageSubtitle' => 'Kelola data ekstrakurikuler sekolah',
            'section' => 'ekstrakurikuler',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['gambar'] = $this->resolveImage($request, null);

        Ekskul::query()->create($data);

        return redirect()->route('admin.ekskul.index')->with('success', 'Ekskul berhasil disimpan!');
    }

    public function update(Request $request, Ekskul $ekskul): RedirectResponse
    {
        $data = $this->validated($request);
        $data['gambar'] = $this->resolveImage($request, $ekskul->gambar);

        $ekskul->update($data);

        return redirect()->route('admin.ekskul.index')->with('success', 'Ekskul berhasil diperbarui!');
    }

    public function destroy(Ekskul $ekskul): RedirectResponse
    {
        $this->images->delete($ekskul->gambar);
        $ekskul->delete();

        return redirect()->route('admin.ekskul.index')->with('success', 'Ekskul berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(['Akademik', 'Olahraga', 'Seni', 'Organisasi', 'Keagamaan', 'Sosial'])],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'gambar' => ['nullable', 'string', 'max:255'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'nama.required' => 'Nama ekskul wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
        ]);
    }

    private function resolveImage(Request $request, ?string $current): string
    {
        if ($request->hasFile('gambar_file')) {
            $this->images->delete($current);

            return $this->images->store($request->file('gambar_file'), 'uploads/ekskul');
        }

        $manual = trim((string) $request->input('gambar', ''));

        return $manual !== '' ? $manual : ($current ?: 'images/ekskul/english-club.png');
    }
}
