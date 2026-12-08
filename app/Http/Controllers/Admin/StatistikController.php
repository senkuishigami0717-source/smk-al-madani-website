<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Statistik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatistikController extends Controller
{
    public function edit(): View
    {
        return view('admin.statistik', [
            'statistik' => Statistik::current(),
            'pageTitle' => 'Kelola Statistik',
            'pageSubtitle' => 'Perbarui angka statistik yang tampil di beranda',
            'section' => 'statistik',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'siswa' => ['required', 'integer', 'min:0', 'max:1000000'],
            'guru' => ['required', 'integer', 'min:0', 'max:100000'],
            'program' => ['required', 'integer', 'min:0', 'max:1000'],
            'kelas' => ['required', 'integer', 'min:0', 'max:10000'],
            'pengunjung' => ['required', 'string', 'max:20'],
        ]);

        Statistik::current()->update($data);

        return redirect()->route('admin.statistik.edit')->with('success', 'Statistik berhasil disimpan!');
    }
}
