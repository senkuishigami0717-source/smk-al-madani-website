<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Ekskul;
use App\Models\EkskulFoto;
use App\Models\Galeri;
use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Pesan;
use App\Models\Statistik;
use App\Models\Testimoni;
use App\Models\Tentang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $statistik = Cache::remember('home.statistik', 600, fn () => Statistik::current());
        $berita = Cache::remember(
            'home.berita',
            600,
            fn () => Berita::query()->published()->orderByDesc('tanggal')->orderByDesc('id')->take(3)->get()
        );
        $galeri = Cache::remember(
            'home.galeri',
            600,
            fn () => Galeri::query()->latest('id')->take(6)->get()
        );
        $heroFotos = Cache::remember('home.hero', 600, function () {
            $galeriFotos = Galeri::query()
                ->latest('id')
                ->get(['id', 'judul', 'gambar'])
                ->map(fn (Galeri $item) => [
                    'url' => $item->gambar_url,
                    'caption' => $item->judul,
                ]);

            $ekskulFotos = EkskulFoto::query()
                ->with('ekskul:id,nama')
                ->latest('id')
                ->get()
                ->map(fn (EkskulFoto $foto) => [
                    'url' => $foto->gambar_url,
                    'caption' => filled($foto->keterangan)
                        ? $foto->keterangan
                        : 'Kegiatan '.($foto->ekskul?->nama ?: 'Ekstrakurikuler'),
                ]);

            return $galeriFotos
                ->concat($ekskulFotos)
                ->unique('url')
                ->values()
                ->all();
        });
        $ekskul = Cache::remember(
            'home.ekskul',
            600,
            fn () => Ekskul::query()->orderBy('kategori')->orderBy('nama')->get()
        );
        $guru = Cache::remember(
            'home.guru',
            600,
            fn () => Guru::query()->orderBy('urutan')->orderBy('id')->get()
        );
        $jurusan = Cache::remember(
            'home.jurusan',
            600,
            fn () => Jurusan::query()->orderBy('urutan')->get()
        );
        $testimoni = Cache::remember(
            'home.testimoni',
            600,
            fn () => Testimoni::query()->aktif()->orderBy('urutan')->orderBy('id')->get()
        );
        $tentang = Cache::remember('tentang.content', 600, fn () => Tentang::current());

        return view('public.home', compact('statistik', 'berita', 'galeri', 'heroFotos', 'ekskul', 'guru', 'jurusan', 'testimoni', 'tentang'));
    }

    public function tentang(): View
    {
        $tentang = Cache::remember('tentang.content', 600, fn () => Tentang::current());

        return view('public.tentang', compact('tentang'));
    }

    public function beritaIndex(Request $request): View
    {
        $kategori = Str::upper((string) $request->query('kategori', ''));
        $search = trim((string) $request->query('q', ''));

        $berita = Berita::query()
            ->published()
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';

                $query->where(function ($query) use ($term): void {
                    $query->where('judul', 'like', $term)
                        ->orWhere('ringkasan', 'like', $term)
                        ->orWhere('konten', 'like', $term);
                });
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.berita.index', compact('berita', 'kategori'));
    }

    public function beritaShow(string $slug): View
    {
        $berita = Berita::query()->published()->where('slug', $slug)->firstOrFail();

        DB::table('beritas')->where('id', $berita->id)->increment('views');

        $lainnya = Berita::query()
            ->published()
            ->whereKeyNot($berita->id)
            ->orderByDesc('tanggal')
            ->take(3)
            ->get();

        return view('public.berita.show', compact('berita', 'lainnya'));
    }

    public function galeri(Request $request): View
    {
        $kategori = Str::lower((string) $request->query('kategori', ''));

        $galeri = Galeri::query()
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->latest('id')
            ->get();

        return view('public.galeri', compact('galeri', 'kategori'));
    }

    public function ekskulIndex(Request $request): View
    {
        $kategori = Str::lower((string) $request->query('kategori', ''));

        $ekskul = Ekskul::query()
            ->when($kategori !== '', fn ($query) => $query->whereRaw('LOWER(kategori) = ?', [$kategori]))
            ->orderBy('kategori')
            ->orderBy('nama')
            ->get();

        return view('public.ekskul.index', compact('ekskul', 'kategori'));
    }

    public function ekskulShow(string $slug): View
    {
        $ekskul = Ekskul::query()->with('fotos')->where('slug', $slug)->firstOrFail();

        $lainnya = Ekskul::query()
            ->whereKeyNot($ekskul->id)
            ->orderBy('nama')
            ->take(3)
            ->get();

        return view('public.ekskul.show', compact('ekskul', 'lainnya'));
    }

    public function jurusanShow(string $slug): View
    {
        $jurusan = Jurusan::query()->where('slug', $slug)->firstOrFail();

        $lainnya = Jurusan::query()
            ->whereKeyNot($jurusan->id)
            ->orderBy('urutan')
            ->get();

        return view('public.jurusan.show', compact('jurusan', 'lainnya'));
    }

    public function kontak(): View
    {
        return view('public.kontak');
    }

    public function kontakStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:100'],
            'telp' => ['required', 'string', 'max:30'],
            'subjek' => ['required', 'string', 'max:200'],
            'pesan' => ['required', 'string', 'max:5000'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'telp.required' => 'Nomor telepon wajib diisi.',
            'subjek.required' => 'Subjek wajib dipilih.',
            'pesan.required' => 'Pesan wajib diisi.',
        ]);

        if (filled($request->input('website'))) {
            return redirect()->route('kontak')->with('status', 'Pesan berhasil dikirim. Terima kasih!');
        }

        Pesan::query()->create([
            ...$data,
            'status' => 'baru',
            'tanggal' => now(),
        ]);

        return redirect()->route('kontak')->with('status', 'Pesan berhasil dikirim. Terima kasih!');
    }
}
