<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Berita;
use App\Models\Ekskul;
use App\Models\EkskulFoto;
use App\Models\Galeri;
use App\Models\Guru;
use App\Models\Nilai;
use App\Models\Pesan;
use App\Models\Siswa;
use App\Models\Testimoni;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ResetDataController extends Controller
{
    public function __construct(private readonly ImageService $images)
    {
    }

    public function show(): View
    {
        return view('admin.reset', [
            'pageTitle' => 'Reset Data',
            'pageSubtitle' => 'Hapus seluruh data konten dan akademik',
            'section' => 'reset',
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
            'confirmation' => ['required', 'in:HAPUS'],
        ], [
            'confirmation.in' => 'Ketik HAPUS untuk mengonfirmasi.',
        ]);

        if (! Hash::check($request->input('password'), $request->user()->password)) {
            throw ValidationException::withMessages([
                'password' => 'Password administrator tidak sesuai.',
            ]);
        }

        DB::transaction(function (): void {
            Absensi::query()->delete();
            Nilai::query()->delete();
            Siswa::query()->delete();
            Berita::query()->delete();
            Galeri::query()->delete();

            $akunEkskul = User::query()->where('role', 'ekskul')->get();
            foreach ($akunEkskul as $akun) {
                $this->images->delete($akun->foto);
                $akun->delete();
            }

            foreach (EkskulFoto::query()->get() as $foto) {
                $this->images->delete($foto->gambar);
            }

            EkskulFoto::query()->delete();
            Ekskul::query()->delete();
            Guru::query()->delete();
            Testimoni::query()->delete();
            Pesan::query()->delete();
        });

        Berita::flushPublicCache();

        return redirect()->route('admin.dashboard')->with('success', 'Seluruh data konten dan akademik berhasil direset.');
    }
}
