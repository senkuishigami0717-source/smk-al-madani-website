<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->where('role', '!=', 'ekskul')
            ->orderBy('role')
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString();
        $editing = $request->integer('edit')
            ? User::query()->where('role', '!=', 'ekskul')->find($request->integer('edit'))
            : null;

        return view('admin.pengguna', [
            'users' => $users,
            'editing' => $editing,
            'creating' => $request->boolean('create'),
            'pageTitle' => 'Kelola Pengguna',
            'pageSubtitle' => 'Atur akun dan hak akses pengguna sistem',
            'section' => 'pengguna',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        User::query()->create($data);

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if ($user->isEkskul()) {
            return redirect()->route('admin.ekskul.index')
                ->withErrors(['user' => 'Akun ekskul dikelola melalui menu Akun Ekstrakurikuler.']);
        }

        $data = $this->validated($request, $user);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        if ($user->is($request->user()) && ($data['role'] ?? null) !== 'admin') {
            return back()->withErrors(['role' => 'Anda tidak dapat mengubah role akun sendiri.']);
        }

        if ($user->is($request->user()) && ($data['status'] ?? null) === 'nonaktif') {
            return back()->withErrors(['status' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
        }

        DB::transaction(function () use ($user, $data): void {
            $oldEmail = $user->email;
            $user->update($data);
            $user->moveEmailReferences($oldEmail);
        });

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil diperbarui!');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->isEkskul()) {
            return redirect()->route('admin.ekskul.index')
                ->withErrors(['user' => 'Akun ekskul dikelola melalui menu Akun Ekstrakurikuler.']);
        }

        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun sendiri.']);
        }

        if ($user->isAdmin() && User::query()->where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['user' => 'Minimal harus ada satu administrator.']);
        }

        DB::transaction(function () use ($user): void {
            Jadwal::query()->where('guru_email', $user->email)->delete();
            $user->delete();
        });

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', Password::min(6)],
            'role' => ['required', Rule::in(['admin', 'guru', 'kepsek', 'pengguna'])],
            'jabatan' => ['nullable', 'string', 'max:150'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);
    }
}
