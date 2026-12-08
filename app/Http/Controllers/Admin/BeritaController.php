<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Services\ImageService;
use App\Support\DateInput;
use App\Support\Html;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function __construct(private readonly ImageService $images)
    {
    }

    public function index(Request $request): View
    {
        $berita = Berita::query()->orderByDesc('tanggal')->orderByDesc('id')->paginate(12)->withQueryString();
        $editing = $request->integer('edit') ? Berita::query()->find($request->integer('edit')) : null;
        $creating = $request->boolean('create');

        return view('admin.berita', [
            'berita' => $berita,
            'editing' => $editing,
            'creating' => $creating,
            'pageTitle' => 'Kelola Berita',
            'pageSubtitle' => 'Tambah, ubah, dan publikasikan berita sekolah',
            'section' => 'berita',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = null;
        $data['konten'] = Html::clean($data['konten']);
        $data['gambar'] = $this->resolveImage($request, null);
        $data['penulis'] = ($data['penulis'] ?? null) ?: $request->user()->nama;

        Berita::query()->create($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil disimpan!');
    }

    public function update(Request $request, Berita $berita): RedirectResponse
    {
        $data = $this->validated($request, $berita);
        $data['konten'] = Html::clean($data['konten']);
        $data['gambar'] = $this->resolveImage($request, $berita->gambar);
        $data['penulis'] = ($data['penulis'] ?? null) ?: $request->user()->nama;

        $berita->update($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy(Berita $berita): RedirectResponse
    {
        $this->images->delete($berita->gambar);
        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }

    private function validated(Request $request, ?Berita $berita = null): array
    {
        // The original form accepts Indonesian text dates such as "15 Januari 2026".
        $request->merge(['tanggal' => DateInput::toDateString($request->input('tanggal'))]);

        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:50'],
            'tanggal' => ['required', 'date'],
            'ringkasan' => ['required', 'string', 'max:500'],
            'gambar' => ['nullable', 'string', 'max:255'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'konten' => ['required', 'string', 'max:50000'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'penulis' => ['nullable', 'string', 'max:150'],
        ], [
            'judul.required' => 'Judul berita wajib diisi.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'ringkasan.required' => 'Ringkasan wajib diisi.',
            'konten.required' => 'Konten berita wajib diisi.',
            'gambar_file.image' => 'File harus berupa gambar.',
            'gambar_file.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);
    }

    private function resolveImage(Request $request, ?string $current): string
    {
        if ($request->hasFile('gambar_file')) {
            $this->images->delete($current);

            return $this->images->store($request->file('gambar_file'), 'uploads/berita');
        }

        $manual = trim((string) $request->input('gambar', ''));

        return $manual !== '' ? $manual : ($current ?: 'images/galeri-1.jpg');
    }
}
