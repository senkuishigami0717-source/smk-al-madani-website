<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $siswa = Siswa::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($inner) use ($q): void {
                    $inner->where('nama', 'like', "%{$q}%")
                        ->orWhere('nis', 'like', "%{$q}%")
                        ->orWhere('kelas', 'like', "%{$q}%");
                });
            })
            ->orderBy('kelas')
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString();

        return view('guru.siswa', [
            'siswa' => $siswa,
            'q' => $q,
            'pageTitle' => 'Data Siswa',
            'pageSubtitle' => 'Daftar siswa di kelas yang kamu ajar',
            'section' => 'siswa',
        ]);
    }
}
