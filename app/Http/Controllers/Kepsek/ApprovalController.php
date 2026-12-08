<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function index(): View
    {
        $berita = Berita::query()
            ->where('status', 'draft')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('kepsek.approval', [
            'berita' => $berita,
            'pageTitle' => 'Approval Berita',
            'pageSubtitle' => 'Review berita sebelum dipublikasi',
            'section' => 'approval',
        ]);
    }

    public function approve(Berita $berita): RedirectResponse
    {
        $berita->update(['status' => 'published']);

        return redirect()->route('kepsek.approval.index')
            ->with('success', 'Berita "'.$berita->judul.'" berhasil disetujui dan dipublikasi!');
    }

    public function reject(Berita $berita): RedirectResponse
    {
        $judul = $berita->judul;
        $berita->delete();

        return redirect()->route('kepsek.approval.index')
            ->with('success', 'Berita "'.$judul.'" ditolak dan dihapus.');
    }
}
