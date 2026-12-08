<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimoni;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimoniController extends Controller
{
    public function __construct(private readonly ImageService $images)
    {
    }

    public function index(Request $request): View
    {
        $testimoni = Testimoni::query()->orderBy('urutan')->orderBy('id')->get();
        $editing = $request->integer('edit') ? Testimoni::query()->find($request->integer('edit')) : null;

        return view('admin.testimoni', [
            'testimoni' => $testimoni,
            'editing' => $editing,
            'creating' => $request->boolean('create'),
            'pageTitle' => 'Testimoni Alumni',
            'pageSubtitle' => 'Kelola testimoni dan foto alumni yang tampil di beranda',
            'section' => 'testimoni',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['foto'] = $this->resolvePhoto($request, null);

        Testimoni::query()->create($data);

        return redirect()->route('admin.testimoni.index')->with('success', 'Testimoni berhasil disimpan!');
    }

    public function update(Request $request, Testimoni $testimoni): RedirectResponse
    {
        $data = $this->validated($request);
        $data['foto'] = $this->resolvePhoto($request, $testimoni->foto);

        $testimoni->update($data);

        return redirect()->route('admin.testimoni.index')->with('success', 'Testimoni berhasil diperbarui!');
    }

    public function destroy(Testimoni $testimoni): RedirectResponse
    {
        $this->images->delete($testimoni->foto);

        $testimoni->delete();

        return redirect()->route('admin.testimoni.index')->with('success', 'Testimoni berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'jurusan' => ['nullable', 'string', 'max:30'],
            'angkatan' => ['nullable', 'string', 'max:20'],
            'isi' => ['required', 'string', 'max:1000'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
            'foto' => ['nullable', 'string', 'max:255'],
            'foto_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'nama.required' => 'Nama alumni wajib diisi.',
            'isi.required' => 'Isi testimoni wajib diisi.',
        ]);

        $data['urutan'] = (int) ($data['urutan'] ?? 0);
        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }

    private function resolvePhoto(Request $request, ?string $current): ?string
    {
        if ($request->hasFile('foto_file')) {
            $this->images->delete($current);

            return $this->images->store($request->file('foto_file'), 'uploads/testimoni');
        }

        $manual = trim((string) $request->input('foto', ''));

        return $manual !== '' ? $manual : $current;
    }
}
