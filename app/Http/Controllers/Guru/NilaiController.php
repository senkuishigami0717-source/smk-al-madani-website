<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $nilai = Nilai::query()
            ->with('siswa')
            ->where('guru_email', $user->email)
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $editing = null;
        if ($request->integer('edit')) {
            $editing = Nilai::query()
                ->where('guru_email', $user->email)
                ->find($request->integer('edit'));
        }

        return view('guru.nilai', [
            'nilai' => $nilai,
            'siswa' => Siswa::query()->orderBy('kelas')->orderBy('nama')->get(),
            'editing' => $editing,
            'creating' => $request->boolean('create'),
            'pageTitle' => 'Input Nilai',
            'pageSubtitle' => 'Masukkan nilai tugas, UTS, dan UAS siswa',
            'section' => 'nilai',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $this->ensureUnique($data);

        Nilai::query()->create([
            ...$data,
            'guru_email' => $request->user()->email,
        ]);

        return redirect()->route('guru.nilai.index')->with('success', 'Nilai berhasil disimpan!');
    }

    public function update(Request $request, Nilai $nilai): RedirectResponse
    {
        abort_unless($nilai->guru_email === $request->user()->email, 403);

        $data = $this->validated($request);
        $this->ensureUnique($data, $nilai->id);

        $nilai->update($data);

        return redirect()->route('guru.nilai.index')->with('success', 'Nilai berhasil diperbarui!');
    }

    public function destroy(Request $request, Nilai $nilai): RedirectResponse
    {
        abort_unless($nilai->guru_email === $request->user()->email, 403);

        $nilai->delete();

        return redirect()->route('guru.nilai.index')->with('success', 'Nilai berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'siswa_id' => ['required', 'integer', 'exists:siswas,id'],
            'mapel' => ['required', 'string', 'max:100'],
            'tugas' => ['required', 'integer', 'min:0', 'max:100'],
            'uts' => ['required', 'integer', 'min:0', 'max:100'],
            'uas' => ['required', 'integer', 'min:0', 'max:100'],
            'semester' => ['required', Rule::in(['Ganjil', 'Genap'])],
        ], [
            'siswa_id.required' => 'Pilih siswa terlebih dahulu.',
            'mapel.required' => 'Mata pelajaran wajib diisi.',
        ]);
    }

    private function ensureUnique(array $data, ?int $ignore = null): void
    {
        $exists = Nilai::query()
            ->where('siswa_id', $data['siswa_id'])
            ->where('mapel', $data['mapel'])
            ->where('semester', $data['semester'])
            ->when($ignore, fn ($query) => $query->whereKeyNot($ignore))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'mapel' => 'Nilai untuk siswa, mapel, dan semester tersebut sudah ada.',
            ]);
        }
    }
}
