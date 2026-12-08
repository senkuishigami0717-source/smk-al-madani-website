<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JurusanController extends Controller
{
    public function __construct(private readonly ImageService $images)
    {
    }

    public function index(Request $request): View
    {
        $jurusan = Jurusan::query()->orderBy('urutan')->orderBy('nama')->get();
        $editing = $request->integer('edit') ? Jurusan::query()->find($request->integer('edit')) : null;

        return view('admin.jurusan', [
            'jurusan' => $jurusan,
            'editing' => $editing,
            'creating' => $request->boolean('create'),
            'pageTitle' => 'Program Keahlian',
            'pageSubtitle' => 'Kelola data jurusan yang tampil di website',
            'section' => 'jurusan',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['logo'] = $this->resolveImage($request, 'logo_file', 'logo', null, 'uploads/jurusan');
        $data['hero_image'] = $this->resolveImage($request, 'hero_file', 'hero_image', null, 'uploads/jurusan');

        Jurusan::query()->create($data);

        return redirect()->route('admin.jurusan.index')->with('success', 'Jurusan berhasil disimpan!');
    }

    public function update(Request $request, Jurusan $jurusan): RedirectResponse
    {
        $data = $this->validated($request);
        $data['logo'] = $this->resolveImage($request, 'logo_file', 'logo', $jurusan->logo, 'uploads/jurusan');
        $data['hero_image'] = $this->resolveImage($request, 'hero_file', 'hero_image', $jurusan->hero_image, 'uploads/jurusan');

        $jurusan->update($data);

        return redirect()->route('admin.jurusan.index')->with('success', 'Jurusan berhasil diperbarui!');
    }

    public function destroy(Jurusan $jurusan): RedirectResponse
    {
        $this->images->delete($jurusan->logo);
        $this->images->delete($jurusan->hero_image);

        $jurusan->delete();

        return redirect()->route('admin.jurusan.index')->with('success', 'Jurusan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:30'],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'kode' => ['nullable', 'string', 'max:30'],
            'durasi' => ['nullable', 'string', 'max:30'],
            'akreditasi' => ['nullable', 'string', 'max:10'],
            'kuota' => ['nullable', 'string', 'max:30'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'kompetensi' => ['nullable', 'string', 'max:5000'],
            'karier' => ['nullable', 'string', 'max:5000'],
            'fasilitas' => ['nullable', 'string', 'max:5000'],
            'logo' => ['nullable', 'string', 'max:255'],
            'hero_image' => ['nullable', 'string', 'max:255'],
            'logo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'nama.required' => 'Nama singkat jurusan wajib diisi.',
            'nama_lengkap.required' => 'Nama lengkap jurusan wajib diisi.',
            'deskripsi.required' => 'Deskripsi jurusan wajib diisi.',
        ]);

        $data['kompetensi'] = $this->toList($data['kompetensi'] ?? null);
        $data['karier'] = $this->toList($data['karier'] ?? null);
        $data['fasilitas'] = $this->toList($data['fasilitas'] ?? null);
        $data['urutan'] = (int) ($data['urutan'] ?? 0);
        $data['kode'] = ($data['kode'] ?? null) ?: null;
        $data['durasi'] = ($data['durasi'] ?? null) ?: '3 Tahun';
        $data['akreditasi'] = ($data['akreditasi'] ?? null) ?: 'A';
        $data['kuota'] = ($data['kuota'] ?? null) ?: '36 Siswa';

        return $data;
    }

    /**
     * Ubah textarea (satu poin per baris) menjadi array JSON.
     */
    private function toList(?string $value): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $value))
            ->map(fn (string $item): string => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    private function resolveImage(
        Request $request,
        string $fileField,
        string $pathField,
        ?string $current,
        string $folder,
    ): ?string {
        if ($request->hasFile($fileField)) {
            $this->images->delete($current);

            return $this->images->store($request->file($fileField), $folder);
        }

        $manual = trim((string) $request->input($pathField, ''));

        return $manual !== '' ? $manual : $current;
    }
}
