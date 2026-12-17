<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ekskul;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class EkskulController extends Controller
{
    private const KATEGORI = ['Akademik', 'Olahraga', 'Seni', 'Organisasi', 'Keagamaan', 'Sosial'];

    public function __construct(private readonly ImageService $images)
    {
    }

    public function index(Request $request): View
    {
        $ekskul = Ekskul::query()->with('user')->withCount('fotos')->orderBy('kategori')->orderBy('nama')->get();

        $akunEkskul = null;

        if ($request->integer('akun')) {
            $akunEkskul = Ekskul::query()->with('user')->find($request->integer('akun'));
        } elseif (old('form_type') === 'akun' && old('ekskul_id')) {
            $akunEkskul = Ekskul::query()->with('user')->find(old('ekskul_id'));
        }

        return view('admin.ekskul', [
            'ekskul' => $ekskul,
            'akunEkskul' => $akunEkskul,
            'creating' => $request->boolean('create') || old('form_type') === 'create',
            'kategoriOptions' => self::KATEGORI,
            'pageTitle' => 'Akun Ekstrakurikuler',
            'pageSubtitle' => 'Buat akun pengelola ekskul; konten dan foto diubah dari panel masing-masing ekskul',
            'section' => 'ekstrakurikuler',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ekskul_nama' => ['required', 'string', 'max:150', Rule::unique('ekskuls', 'nama')],
            'kategori' => ['required', Rule::in(self::KATEGORI)],
            'akun_nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')],
            'password' => ['required', 'string', Password::min(6)],
        ], $this->messages());

        DB::transaction(function () use ($data): void {
            $ekskul = Ekskul::query()->create([
                'nama' => $data['ekskul_nama'],
                'kategori' => $data['kategori'],
                'deskripsi' => null,
            ]);

            User::query()->create([
                'nama' => $data['akun_nama'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'ekskul',
                'ekskul_id' => $ekskul->id,
                'jabatan' => 'Pengelola '.$ekskul->nama,
                'status' => 'aktif',
            ]);
        });

        return redirect()->route('admin.ekskul.index')->with('success', 'Ekskul dan akun pengelolanya berhasil dibuat. Pengelola dapat login untuk melengkapi profil dan foto ekskul.');
    }

    public function storeAccount(Request $request, Ekskul $ekskul): RedirectResponse
    {
        if ($ekskul->user) {
            return back()->withErrors(['akun' => 'Ekskul ini sudah memiliki akun pengelola.']);
        }

        $data = $request->validate([
            'akun_nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')],
            'password' => ['required', 'string', Password::min(6)],
        ], $this->messages());

        User::query()->create([
            'nama' => $data['akun_nama'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'ekskul',
            'ekskul_id' => $ekskul->id,
            'jabatan' => 'Pengelola '.$ekskul->nama,
            'status' => 'aktif',
        ]);

        return redirect()->route('admin.ekskul.index')->with('success', 'Akun pengelola '.$ekskul->nama.' berhasil dibuat.');
    }

    public function updateAccount(Request $request, Ekskul $ekskul): RedirectResponse
    {
        $user = $ekskul->user;

        if (! $user) {
            return back()->withErrors(['akun' => 'Ekskul ini belum memiliki akun pengelola.']);
        }

        $data = $request->validate([
            'akun_nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', Password::min(6)],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ], $this->messages());

        $user->nama = $data['akun_nama'];
        $user->email = $data['email'];
        $user->status = $data['status'];

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return redirect()->route('admin.ekskul.index')->with('success', 'Akun pengelola '.$ekskul->nama.' berhasil diperbarui.');
    }

    public function destroyAccount(Ekskul $ekskul): RedirectResponse
    {
        $user = $ekskul->user;

        if ($user) {
            $this->images->delete($user->foto);
            $user->delete();
        }

        return redirect()->route('admin.ekskul.index')->with('success', 'Akun pengelola ekskul berhasil dihapus. Data ekskul tetap tersimpan.');
    }

    public function destroy(Ekskul $ekskul): RedirectResponse
    {
        $user = $ekskul->user;

        $this->images->delete($ekskul->gambar);

        foreach ($ekskul->fotos()->get() as $foto) {
            $this->images->delete($foto->gambar);
        }

        DB::transaction(function () use ($ekskul, $user): void {
            if ($user) {
                $this->images->delete($user->foto);
                $user->delete();
            }

            $ekskul->delete();
        });

        return redirect()->route('admin.ekskul.index')->with('success', 'Ekskul beserta akun pengelolanya berhasil dihapus.');
    }

    private function messages(): array
    {
        return [
            'ekskul_nama.required' => 'Nama ekskul wajib diisi.',
            'ekskul_nama.unique' => 'Nama ekskul sudah terdaftar.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'akun_nama.required' => 'Nama penanggung jawab wajib diisi.',
            'email.required' => 'Email login wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'status.required' => 'Status wajib dipilih.',
        ];
    }
}
