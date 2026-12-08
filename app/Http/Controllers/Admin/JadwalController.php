<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $guru = User::query()
            ->where('role', 'guru')
            ->orderBy('nama')
            ->get();

        $filterGuru = trim((string) $request->query('guru_email', ''));

        $jadwal = Jadwal::query()
            ->with('guru')
            ->when($filterGuru !== '', fn ($query) => $query->where('guru_email', $filterGuru))
            ->orderBy('guru_email')
            ->urutHari()
            ->paginate(50)
            ->withQueryString();

        $editing = $request->integer('edit') ? Jadwal::query()->find($request->integer('edit')) : null;

        return view('admin.jadwal', [
            'jadwal' => $jadwal,
            'guru' => $guru,
            'editing' => $editing,
            'creating' => $request->boolean('create'),
            'filterGuru' => $filterGuru,
            'hariOptions' => Jadwal::HARI,
            'pageTitle' => 'Jadwal Pelajaran',
            'pageSubtitle' => 'Atur jadwal mengajar setiap guru',
            'section' => 'jadwal',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Jadwal::query()->create($this->validated($request));

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil disimpan!');
    }

    public function update(Request $request, Jadwal $jadwal): RedirectResponse
    {
        $jadwal->update($this->validated($request, $jadwal));

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    private function validated(Request $request, ?Jadwal $jadwal = null): array
    {
        $data = $request->validate([
            'guru_email' => [
                'required',
                'string',
                'max:100',
                Rule::exists('users', 'email')->where(fn ($query) => $query->where('role', 'guru')),
            ],
            'hari' => ['required', Rule::in(Jadwal::HARI)],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kelas' => ['required', 'string', 'max:50'],
            'mapel' => ['required', 'string', 'max:150'],
            'ruang' => ['nullable', 'string', 'max:100'],
        ], [
            'guru_email.required' => 'Pilih guru yang mengajar.',
            'guru_email.exists' => 'Akun guru tidak ditemukan.',
            'hari.required' => 'Pilih hari mengajar.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus lebih lambat dari jam mulai.',
            'kelas.required' => 'Kelas wajib diisi.',
            'mapel.required' => 'Mata pelajaran wajib diisi.',
        ]);

        $bentrok = Jadwal::query()
            ->where('guru_email', $data['guru_email'])
            ->where('hari', $data['hari'])
            ->when($jadwal, fn ($query) => $query->whereKeyNot($jadwal->getKey()))
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Guru ini sudah memiliki jadwal lain pada jam tersebut.',
            ]);
        }

        return $data;
    }
}
