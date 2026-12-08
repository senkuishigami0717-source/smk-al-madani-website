<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PesanController extends Controller
{
    public function index(): View
    {
        return view('admin.pesan', [
            'pesan' => Pesan::query()->latest('tanggal')->get(),
            'pesanBaru' => Pesan::query()->baru()->count(),
            'pageTitle' => 'Pesan Kontak',
            'pageSubtitle' => 'Pesan masuk dari pengunjung website',
            'section' => 'pesan',
        ]);
    }

    public function read(Pesan $pesan): RedirectResponse
    {
        $pesan->update(['status' => 'dibaca']);

        return redirect()->route('admin.pesan.index')->with('success', 'Pesan ditandai sudah dibaca.');
    }

    public function destroy(Pesan $pesan): RedirectResponse
    {
        $pesan->delete();

        return redirect()->route('admin.pesan.index')->with('success', 'Pesan berhasil dihapus.');
    }
}
