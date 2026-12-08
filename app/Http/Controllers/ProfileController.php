<?php

namespace App\Http\Controllers;

use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly ImageService $images) {}

    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'pageTitle' => 'Profil Saya',
            'pageSubtitle' => 'Perbarui informasi akun, foto, dan password Anda',
            'section' => 'profil',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'jabatan' => ['nullable', 'string', 'max:150'],
            'foto_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(6)],
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'current_password.required_with' => 'Masukkan password saat ini untuk mengganti password.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'foto_file.image' => 'File harus berupa gambar.',
            'foto_file.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto_file.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $oldEmail = $user->email;

        if ($request->hasFile('foto_file')) {
            $this->images->delete($user->foto);
            $user->foto = $this->images->store($request->file('foto_file'), 'uploads/avatars');
        }

        DB::transaction(function () use ($user, $data, $oldEmail): void {
            $user->nama = $data['nama'];
            $user->email = $data['email'];
            $user->jabatan = $data['jabatan'] ?? null;

            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }

            $user->save();
            $user->moveEmailReferences($oldEmail);
        });

        if (! empty($data['password'])) {
            $request->session()->regenerate();
        }

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui!');
    }

    public function destroyPhoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        $this->images->delete($user->foto);
        $user->forceFill(['foto' => null])->save();

        return redirect()->route('profile.edit')->with('success', 'Foto profil berhasil dihapus.');
    }
}
