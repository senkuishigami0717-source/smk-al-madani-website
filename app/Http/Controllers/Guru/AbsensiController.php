<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $absensi = Absensi::query()
            ->with('siswa')
            ->where('guru_email', $user->email)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $editing = null;
        if ($request->integer('edit')) {
            $editing = Absensi::query()
                ->where('guru_email', $user->email)
                ->find($request->integer('edit'));
        }

        return view('guru.absensi', [
            'absensi' => $absensi,
            'siswa' => Siswa::query()->orderBy('kelas')->orderBy('nama')->get(),
            'editing' => $editing,
            'creating' => $request->boolean('create'),
            'pageTitle' => 'Absensi Siswa',
            'pageSubtitle' => 'Catat kehadiran siswa harian',
            'section' => 'absensi',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Absensi::query()->updateOrCreate(
            ['siswa_id' => $data['siswa_id'], 'tanggal' => $data['tanggal']],
            ['status' => $data['status'], 'guru_email' => $request->user()->email]
        );

        return redirect()->route('guru.absensi.index')->with('success', 'Absensi berhasil disimpan!');
    }

    public function update(Request $request, Absensi $absensi): RedirectResponse
    {
        abort_unless($absensi->guru_email === $request->user()->email, 403);

        $data = $this->validated($request);
        $absensi->update([
            ...$data,
            'guru_email' => $request->user()->email,
        ]);

        return redirect()->route('guru.absensi.index')->with('success', 'Absensi berhasil diperbarui!');
    }

    public function destroy(Request $request, Absensi $absensi): RedirectResponse
    {
        abort_unless($absensi->guru_email === $request->user()->email, 403);

        $absensi->delete();

        return redirect()->route('guru.absensi.index')->with('success', 'Absensi berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'siswa_id' => ['required', 'integer', 'exists:siswas,id'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', Rule::in(['hadir', 'izin', 'sakit', 'alpha'])],
        ]);
    }
}
