<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $siswa = Siswa::query()->orderBy('kelas')->orderBy('nama')->paginate(20)->withQueryString();
        $editing = $request->integer('edit') ? Siswa::query()->find($request->integer('edit')) : null;

        return view('admin.siswa', [
            'siswa' => $siswa,
            'editing' => $editing,
            'creating' => $request->boolean('create'),
            'pageTitle' => 'Data Siswa',
            'pageSubtitle' => 'Kelola data siswa sekolah',
            'section' => 'siswa',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Siswa::query()->create($this->validated($request));

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil disimpan!');
    }

    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $siswa->update($this->validated($request, $siswa));

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->delete();

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    private function validated(Request $request, ?Siswa $siswa = null): array
    {
        return $request->validate([
            'nis' => ['required', 'string', 'max:30', Rule::unique('siswas', 'nis')->ignore($siswa?->id)],
            'nama' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', 'max:30'],
            'jurusan' => ['required', 'string', 'max:20'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
        ], [
            'nis.unique' => 'NIS sudah digunakan.',
        ]);
    }
}
