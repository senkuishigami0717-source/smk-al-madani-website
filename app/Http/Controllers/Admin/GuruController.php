<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuruController extends Controller
{
    public function __construct(private readonly ImageService $images)
    {
    }

    public function index(Request $request): View
    {
        $guru = Guru::query()->orderBy('urutan')->orderBy('id')->get();
        $editing = $request->integer('edit') ? Guru::query()->find($request->integer('edit')) : null;

        return view('admin.guru', [
            'guru' => $guru,
            'editing' => $editing,
            'creating' => $request->boolean('create'),
            'pageTitle' => 'Guru & Staff',
            'pageSubtitle' => 'Kelola profil guru dan tenaga kependidikan',
            'section' => 'guru',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['gambar'] = $this->resolveImage($request, null);

        Guru::query()->create($data);

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil disimpan!');
    }

    public function update(Request $request, Guru $guru): RedirectResponse
    {
        $data = $this->validated($request);
        $data['gambar'] = $this->resolveImage($request, $guru->gambar);

        $guru->update($data);

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil diperbarui!');
    }

    public function destroy(Guru $guru): RedirectResponse
    {
        $this->images->delete($guru->gambar);
        $guru->delete();

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:200'],
            'jabatan' => ['required', 'string', 'max:150'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'gambar' => ['nullable', 'string', 'max:255'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    private function resolveImage(Request $request, ?string $current): string
    {
        if ($request->hasFile('gambar_file')) {
            $this->images->delete($current);

            return $this->images->store($request->file('gambar_file'), 'uploads/guru');
        }

        $manual = trim((string) $request->input('gambar', ''));

        return $manual !== '' ? $manual : ($current ?: 'images/guru-1.jpg');
    }
}
