<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(): View
    {
        $nilai = Nilai::query()
            ->with('siswa')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $ringkasan = DB::table('nilais')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('AVG((tugas + uts + uas) / 3) as rata')
            ->selectRaw('MAX((tugas + uts + uas) / 3) as tertinggi')
            ->selectRaw('MIN((tugas + uts + uas) / 3) as terendah')
            ->first();

        $stats = [
            'rata' => (int) round((float) ($ringkasan->rata ?? 0)),
            'tertinggi' => (int) round((float) ($ringkasan->tertinggi ?? 0)),
            'terendah' => (int) round((float) ($ringkasan->terendah ?? 0)),
            'total' => (int) ($ringkasan->total ?? 0),
        ];

        return view('kepsek.laporan', [
            'nilai' => $nilai,
            'stats' => $stats,
            'pageTitle' => 'Laporan Akademik',
            'pageSubtitle' => 'Rekap nilai seluruh siswa',
            'section' => 'laporan-akademik',
        ]);
    }
}
