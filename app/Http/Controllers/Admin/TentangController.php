<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tentang;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TentangController extends Controller
{
    public function __construct(private readonly ImageService $images)
    {
    }

    public function edit(): View
    {
        return view('admin.tentang', [
            'tentang' => Tentang::current(),
            'pageTitle' => 'Tentang Kami',
            'pageSubtitle' => 'Ubah isi halaman Tentang Kami yang tampil di website',
            'section' => 'tentang',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $tentang = Tentang::current();

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'paragraf' => ['required', 'string', 'max:10000'],
            'visi' => ['required', 'string', 'max:2000'],
            'misi' => ['nullable', 'string', 'max:5000'],
            'gambar' => ['nullable', 'string', 'max:255'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'foto_kepsek' => ['nullable', 'string', 'max:255'],
            'foto_kepsek_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sejarah' => ['nullable', 'array', 'max:30'],
            'sejarah.*.tahun' => ['nullable', 'string', 'max:10'],
            'sejarah.*.judul' => ['nullable', 'string', 'max:150'],
            'sejarah.*.deskripsi' => ['nullable', 'string', 'max:1000'],
            'fasilitas' => ['nullable', 'array', 'max:30'],
            'fasilitas.*.nama' => ['nullable', 'string', 'max:100'],
            'fasilitas.*.icon' => ['nullable', 'string', 'regex:/^fa-[a-z0-9-]+$/'],
            'fasilitas.*.warna' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'struktur' => ['nullable', 'array', 'max:20'],
            'struktur.*.inisial' => ['nullable', 'string', 'max:4'],
            'struktur.*.jabatan' => ['nullable', 'string', 'max:100'],
            'struktur.*.keterangan' => ['nullable', 'string', 'max:150'],
            'struktur.*.warna' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ], [
            'judul.required' => 'Judul bagian wajib diisi.',
            'paragraf.required' => 'Teks tentang sekolah wajib diisi.',
            'visi.required' => 'Visi wajib diisi.',
        ]);

        $data['paragraf'] = trim($data['paragraf']);
        $data['visi'] = trim($data['visi']);
        $data['misi'] = $this->lines($request->input('misi'));
        $data['sejarah'] = $this->sejarahRows($request->input('sejarah', []));
        $data['fasilitas'] = $this->fasilitasRows($request->input('fasilitas', []));
        $data['struktur'] = $this->strukturRows($request->input('struktur', []));
        $data['gambar'] = $this->resolveImage($request, $tentang->gambar);
        $data['foto_kepsek'] = $this->resolveImage(
            $request,
            $tentang->foto_kepsek,
            'foto_kepsek_file',
            'foto_kepsek',
            'uploads/kepala-sekolah'
        );

        $tentang->update($data);

        return redirect()->route('admin.tentang.edit')->with('success', 'Halaman Tentang Kami berhasil diperbarui!');
    }

    /**
     * @return array<int, string>
     */
    private function lines(?string $value): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $value))
            ->map(fn (string $item): string => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{tahun: string, judul: string, deskripsi: string}>
     */
    private function sejarahRows(mixed $rows): array
    {
        return collect(is_array($rows) ? $rows : [])
            ->map(fn (array $row): array => [
                'tahun' => trim((string) ($row['tahun'] ?? '')),
                'judul' => trim((string) ($row['judul'] ?? '')),
                'deskripsi' => trim((string) ($row['deskripsi'] ?? '')),
            ])
            ->filter(fn (array $row): bool => $row['tahun'] !== '' || $row['judul'] !== '' || $row['deskripsi'] !== '')
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{nama: string, icon: string, warna: string}>
     */
    private function fasilitasRows(mixed $rows): array
    {
        return collect(is_array($rows) ? $rows : [])
            ->map(fn (array $row): array => [
                'nama' => trim((string) ($row['nama'] ?? '')),
                'icon' => trim((string) ($row['icon'] ?? '')) ?: 'fa-school',
                'warna' => $this->color($row['warna'] ?? null),
            ])
            ->filter(fn (array $row): bool => $row['nama'] !== '')
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{inisial: string, jabatan: string, keterangan: string, warna: string}>
     */
    private function strukturRows(mixed $rows): array
    {
        return collect(is_array($rows) ? $rows : [])
            ->map(function (array $row): array {
                $jabatan = trim((string) ($row['jabatan'] ?? ''));

                return [
                    'inisial' => Str::upper(trim((string) ($row['inisial'] ?? ''))) ?: $this->initials($jabatan),
                    'jabatan' => $jabatan,
                    'keterangan' => trim((string) ($row['keterangan'] ?? '')),
                    'warna' => $this->color($row['warna'] ?? null),
                ];
            })
            ->filter(fn (array $row): bool => $row['jabatan'] !== '')
            ->values()
            ->all();
    }

    private function color(mixed $value): string
    {
        $color = trim((string) $value);

        return preg_match('/^#[0-9a-fA-F]{6}$/', $color) ? Str::lower($color) : '#3b82f6';
    }

    private function initials(string $text): string
    {
        $words = preg_split('/\s+/', trim($text)) ?: [];
        $initials = '';

        foreach ($words as $word) {
            if ($word !== '') {
                $initials .= Str::upper(Str::substr($word, 0, 1));
            }

            if (Str::length($initials) >= 2) {
                break;
            }
        }

        return $initials ?: 'SK';
    }

    private function resolveImage(
        Request $request,
        ?string $current,
        string $fileField = 'gambar_file',
        string $pathField = 'gambar',
        string $folder = 'uploads/tentang'
    ): ?string {
        if ($request->hasFile($fileField)) {
            $this->images->delete($current);

            return $this->images->store($request->file($fileField), $folder);
        }

        $manual = trim((string) $request->input($pathField, ''));

        return $manual !== '' ? $manual : $current;
    }
}
